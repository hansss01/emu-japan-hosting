<?php

namespace App\Services;

use App\Config\SortOrderConfig;
use Core\Model;

/**
 * Universal Sort Order Engine - EMU Japan
 * File: app/Services/SortOrderService.php
 */
class SortOrderService extends Model
{
    /**
     * Hitung urutan terakhir (paling bawah) untuk entitas baru
     */
    public function getNextSortOrder(string $entityKey, array $scopeValues = []): int
    {
        $config   = SortOrderConfig::get($entityKey);
        $orderCol = $this->getOrderColumn($config);
        
        [$whereSql, $params] = $this->buildScopeCondition($config['scope'] ?? [], $scopeValues);

        $sql = "SELECT COALESCE(MAX({$orderCol}), 0) + 1 AS next_order 
                FROM {$config['table']} {$whereSql}";

        $result = $this->fetchPDO($sql, $params);
        return (int) ($result['next_order'] ?? 1);
    }

    /**
     * GESER/MOVE URUTAN (Bisa untuk Drag & Drop & Direct Reorder)
     * $newPosition: Posisi target baru (1-based index)
     */
    public function move(string $entityKey, int $id, int $newPosition, array $scopeValues = []): bool
    {
        $config   = SortOrderConfig::get($entityKey);
        $idCol    = $this->getIdColumn($config);
        $orderCol = $this->getOrderColumn($config);

        [$whereSql, $params] = $this->buildScopeCondition($config['scope'] ?? [], $scopeValues);

        // 1. Ambil posisi lama
        $itemSql = "SELECT {$orderCol} FROM {$config['table']} 
                    WHERE {$idCol} = :item_id";
        $item = $this->fetchPDO($itemSql, ['item_id' => $id]);

        if (!$item) {
            return false;
        }

        $oldPosition = (int) $item[$orderCol];

        if ($oldPosition === $newPosition) {
            return true; // Tidak ada perubahan
        }

        // 2. Tentukan max position dalam scope
        $maxOrderSql = "SELECT COALESCE(MAX({$orderCol}), 1) AS max_order 
                        FROM {$config['table']} {$whereSql}";
        $maxRow = $this->fetchPDO($maxOrderSql, $params);
        $maxPosition = (int) ($maxRow['max_order'] ?? 1);

        $newPosition = max(1, min($newPosition, $maxPosition));

        // 3. Shift (Geser) elemen yang terpengaruh
        if ($newPosition < $oldPosition) {
            // Bergerak ke ATAS -> Elemen di antara [new, old-1] digeser DOWN (+1)
            $shiftSql = "UPDATE {$config['table']} 
                         SET {$orderCol} = {$orderCol} + 1 
                         " . ($whereSql ? $whereSql . " AND " : "WHERE ") . "
                         {$orderCol} >= :new_pos 
                         AND {$orderCol} < :old_pos";

            $shiftParams = array_merge($params, [
                'new_pos' => $newPosition,
                'old_pos' => $oldPosition
            ]);
            $this->executePDO($shiftSql, $shiftParams);
        } else {
            // Bergerak ke BAWAH -> Elemen di antara [old+1, new] digeser UP (-1)
            $shiftSql = "UPDATE {$config['table']} 
                         SET {$orderCol} = {$orderCol} - 1 
                         " . ($whereSql ? $whereSql . " AND " : "WHERE ") . "
                         {$orderCol} > :old_pos 
                         AND {$orderCol} <= :new_pos";

            $shiftParams = array_merge($params, [
                'old_pos' => $oldPosition,
                'new_pos' => $newPosition
            ]);
            $this->executePDO($shiftSql, $shiftParams);
        }

        // 4. Set posisi baru item utama
        $updateSql = "UPDATE {$config['table']} 
                      SET {$orderCol} = :new_pos 
                      WHERE {$idCol} = :item_id";

        return $this->executePDO($updateSql, [
            'new_pos' => $newPosition,
            'item_id' => $id
        ]);
    }

    /**
     * Memindahkan item ke scope baru dan mengatur posisi urutan di scope baru tersebut
     */
    public function moveWithScopeChange(string $entityKey, int $id, array $oldScope, array $newScope, int $targetOrder): bool
    {
        // 1. Hapus dari scope lama & reorder scope lama
        $this->removeAndReorder($entityKey, $id, $oldScope);

        // 2. Dapatkan urutan terakhir di scope baru
        $nextOrder = $this->getNextSortOrder($entityKey, $newScope);

        // 3. Pindahkan ke posisi target di scope baru
        return $this->move($entityKey, $id, $targetOrder, $newScope);
    }

    /**
     * NAIKKAN 1 TINGKAT (Move Up)
     */
    public function moveUp(string $entityKey, int $id, array $scopeValues = []): bool
    {
        $config   = SortOrderConfig::get($entityKey);
        $idCol    = $this->getIdColumn($config);
        $orderCol = $this->getOrderColumn($config);

        $item = $this->fetchPDO("SELECT {$orderCol} FROM {$config['table']} WHERE {$idCol} = :id", ['id' => $id]);

        if (!$item) return false;

        $currentPos = (int) $item[$orderCol];
        return $this->move($entityKey, $id, $currentPos - 1, $scopeValues);
    }

    /**
     * TURUNKAN 1 TINGKAT (Move Down)
     */
    public function moveDown(string $entityKey, int $id, array $scopeValues = []): bool
    {
        $config   = SortOrderConfig::get($entityKey);
        $idCol    = $this->getIdColumn($config);
        $orderCol = $this->getOrderColumn($config);

        $item = $this->fetchPDO("SELECT {$orderCol} FROM {$config['table']} WHERE {$idCol} = :id", ['id' => $id]);

        if (!$item) return false;

        $currentPos = (int) $item[$orderCol];
        return $this->move($entityKey, $id, $currentPos + 1, $scopeValues);
    }

    /**
     * HAPUS ITEM & RAPIKAN URUTAN (Re-index gap setelah delete)
     */
    public function removeAndReorder(string $entityKey, int $id, array $scopeValues = []): bool
    {
        $config   = SortOrderConfig::get($entityKey);
        $idCol    = $this->getIdColumn($config);
        $orderCol = $this->getOrderColumn($config);

        // Ambil posisi item yang akan dihapus
        $item = $this->fetchPDO("SELECT {$orderCol} FROM {$config['table']} WHERE {$idCol} = :id", ['id' => $id]);

        if (!$item) {
            return false;
        }

        $deletedPos = (int) $item[$orderCol];

        // 1. Hapus record item
        $deleted = $this->executePDO("DELETE FROM {$config['table']} WHERE {$idCol} = :id", ['id' => $id]);

        if ($deleted) {
            // 2. Kurangi 1 untuk semua item setelah posisi terhapus
            [$whereSql, $params] = $this->buildScopeCondition($config['scope'] ?? [], $scopeValues);

            $shiftSql = "UPDATE {$config['table']} 
                         SET {$orderCol} = {$orderCol} - 1 
                         " . ($whereSql ? $whereSql . " AND " : "WHERE ") . "
                         {$orderCol} > :deleted_pos";

            $params['deleted_pos'] = $deletedPos;
            $this->executePDO($shiftSql, $params);
        }

        return $deleted;
    }

    /**
     * Helper privat untuk mengekstrak Nama Kolom ID (Support CamelCase / SnakeCase)
     */
    private function getIdColumn(array $config): string
    {
        return $config['idColumn'] ?? $config['id_column'] ?? 'id';
    }

    /**
     * Helper privat untuk mengekstrak Nama Kolom Order (Support CamelCase / SnakeCase)
     */
    private function getOrderColumn(array $config): string
    {
        return $config['sortColumn'] ?? $config['order_column'] ?? 'sort_order';
    }

    /**
     * Helper privat untuk membangun klausa WHERE berdasarkan Scope
     */
    private function buildScopeCondition(array $scopeColumns, array $scopeValues): array
    {
        if (empty($scopeColumns)) {
            return ["", []];
        }

        $where  = [];
        $params = [];

        foreach ($scopeColumns as $col) {
            if (array_key_exists($col, $scopeValues) && $scopeValues[$col] !== null) {
                $where[] = "{$col} = :scope_{$col}";
                $params["scope_{$col}"] = $scopeValues[$col];
            } else {
                $where[] = "{$col} IS NULL";
            }
        }

        return ["WHERE " . implode(" AND ", $where), $params];
    }
}