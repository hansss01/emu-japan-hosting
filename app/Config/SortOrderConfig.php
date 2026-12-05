<?php

namespace App\Config;

/**
 * Configuration Registry for Universal Sort Order Engine
 * File: app/Config/SortOrderConfig.php
 */
class SortOrderConfig
{
    private static array $configs = [
        'materials' => [
            'table'        => 'materials',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['category_id']
        ],
        'material_categories' => [
            'table'        => 'material_categories',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => []
        ],
        'flashcards' => [
            'table'        => 'flashcards',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['level_id']
        ],
        'flashcard_decks' => [
            'table'        => 'flashcard_decks',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['level_id']
        ],
        'dictionary' => [
            'table'        => 'dictionary',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['category_id'],
        ],
        'dictionary_categories' => [
            'table'        => 'dictionary_categories',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => [],
        ],
        'conversations' => [
            'table'        => 'conversations',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['category_id'],
        ],
        'how_to' => [
            'table'        => 'how_to',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => [],
        ],
        // Entitas Quiz Categories (Scope Global / Tanpa level_id)
        'quiz_categories' => [
            'table'        => 'quiz_categories',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => [],
        ],
        // Entitas Quizzes (Scope berdasarkan category_id)
        'quizzes' => [
            'table'        => 'quizzes',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['category_id'],
        ],
        // Entitas Quiz Questions (Scope berdasarkan quiz_id)
        'quiz_questions' => [
            'table'        => 'quiz_questions',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => ['quiz_id'],
        ],
        'articles' => [
            'table'        => 'articles',
            'id_column'    => 'id',
            'order_column' => 'sort_order',
            'scope'        => [],
        ],
    ];

    public static function get(string $entityKey): array
    {
        if (!isset(self::$configs[$entityKey])) {
            throw new \InvalidArgumentException("SortOrderConfig: Unregistered entity key [{$entityKey}].");
        }

        return self::$configs[$entityKey];
    }

    public static function has(string $entityKey): bool
    {
        return isset(self::$configs[$entityKey]);
    }
}