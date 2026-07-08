<?php
require_once '../includes/functions.php';

// Hapus semua session
$_SESSION = [];
session_destroy();

// Redirect ke halaman login
redirect(SITE_URL);
?>