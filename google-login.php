<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/Controllers/AuthController.php'; // Sesuaikan lokasi AuthController Anda

$auth = new AuthController();
$auth->redirectToGoogle();