<?php
// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_pasar_dili');
define('DB_USER', 'root');
define('DB_PASS', '');

// Konfigurasi Aplikasi
define('SITE_NAME', 'Sistema Informasaun Merkado Dili');
define('SITE_URL', 'http://localhost/Merkado-Dili/');
define('ADMIN_URL', SITE_URL . 'admin/');

// Zona waktu
date_default_timezone_set('Asia/Dili');

// Koneksi PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
