<?php
require_once __DIR__ . '/config.php';

/**
 * Escape output untuk mencegah XSS
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect ke URL tertentu
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Cek apakah user sudah login sebagai admin
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validasi CSRF token
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitasi input
 */
function sanitize($input) {
    return trim(strip_tags($input));
}

/**
 * Validasi email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Label jenis merkadu
 */
function labelJenisMerkadu($jenis) {
    return $jenis === 'modern' ? 'Merkadu Modernu' : 'Merkadu Tradisionál';
}

/**
 * Badge class Bootstrap untuk jenis merkadu
 */
function badgeJenisMerkadu($jenis) {
    return $jenis === 'modern' ? 'bg-dark' : 'bg-warning text-dark';
}

function formatTanggal($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $timestamp = strtotime($date);
    return date('j', $timestamp) . ' ' . $bulan[date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}
?>