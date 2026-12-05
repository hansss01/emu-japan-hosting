<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : session.php
 * Deskripsi   : Manajemen Session Aplikasi
 * Author      : Raihan
 * Version     : 1.0.0
 * ============================================================
 */

require_once 'config.php';

// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Nama Session
|--------------------------------------------------------------------------
|
| Seluruh data login disimpan dalam array $_SESSION['user']
|
*/

if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = [];
}