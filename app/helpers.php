<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : helpers.php
 * Deskripsi   : Helper functions global aplikasi
 * ============================================================
 */

if (!function_exists('asset')) {
    /**
     * Mengarahkan path relatif ke URL lengkap folder assets
     * Contoh: asset('css/templates/flashcard.css') 
     * Output: http://localhost:8080/emu-japan/assets/css/templates/flashcard.css
     */
    function asset($path = '') {
        $cleanPath = ltrim($path, '/');
        return BASE_URL . 'assets/' . $cleanPath;
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        $cleanPath = ltrim($path, '/');
        return BASE_URL . $cleanPath;
    }
}

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}