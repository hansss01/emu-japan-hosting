<?php

namespace App\Constants;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Constants/ContentStatus.php
 * Deskripsi   : Constant Status Konten Global (Draft, Published, Archived)
 * ============================================================
 */
class ContentStatus
{
    /**
     * Konten masih dalam proses pembuatan/edit.
     */
    public const DRAFT = 0;

    /**
     * Konten telah dipublikasikan.
     */
    public const PUBLISHED = 1;

    /**
     * Konten diarsipkan (disembunyikan dari user).
     */
    public const ARCHIVED = 2;

    /**
     * Mengembalikan seluruh daftar status yang valid.
     */
    public static function all(): array
    {
        return [
            self::DRAFT,
            self::PUBLISHED,
            self::ARCHIVED,
        ];
    }

    /**
     * Mengembalikan pemetaan pasangan [value => label] untuk dropdown select / filter.
     */
    public static function options(): array
    {
        return [
            self::DRAFT     => 'Draft',
            self::PUBLISHED => 'Published',
            self::ARCHIVED  => 'Archived',
        ];
    }

    /**
     * Alias method options() untuk memastikan kompatibilitas penuh
     */
    public static function getOptions(): array
    {
        return self::options();
    }

    /**
     * Mengembalikan label teks berdasarkan nilai integer status.
     */
    public static function label(int $status): string
    {
        return self::options()[$status] ?? 'Unknown';
    }

    /**
     * Alias method label() untuk memastikan kompatibilitas penuh
     */
    public static function getLabel(int $status): string
    {
        return self::label($status);
    }

    /**
     * Mengembalikan class badge Bootstrap untuk Tampilan View.
     */
    public static function badgeClass(int $status): string
    {
        return match ($status) {
            self::DRAFT     => 'bg-warning-subtle text-warning-emphasis',
            self::PUBLISHED => 'bg-success-subtle text-success',
            self::ARCHIVED  => 'bg-secondary-subtle text-secondary',
            default         => 'bg-light text-dark',
        };
    }

    /**
     * Mengembalikan nama icon Bootstrap Icons berdasarkan nilai integer status.
     */
    public static function icon(int $status): string
    {
        return match ($status) {
            self::DRAFT     => 'bi-pencil-square',
            self::PUBLISHED => 'bi-check-circle-fill',
            self::ARCHIVED  => 'bi-archive-fill',
            default         => 'bi-question-circle',
        };
    }

    /**
     * Validasi apakah integer status diizinkan oleh sistem.
     */
    public static function isValid(int $status): bool
    {
        return in_array($status, self::all(), true);
    }
}