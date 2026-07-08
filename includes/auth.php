<?php
require_once __DIR__ . '/functions.php';

// Cek apakah user sudah login untuk halaman admin
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu.";
        redirect(ADMIN_URL . 'index.php');
    }
}

// Login admin
function loginAdmin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        // Regenerasi session ID untuk keamanan
        session_regenerate_id(true);
        
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_nama'] = $admin['nama'];
        $_SESSION['login_time'] = time();
        
        return true;
    }
    return false;
}
?>