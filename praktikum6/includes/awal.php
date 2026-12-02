<?php
// Memulai session sebelum ada output HTML.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Memuat data dan fungsi yang dipakai oleh halaman.
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';
