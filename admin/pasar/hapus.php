<?php
require_once '../../includes/auth.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "ID Merkadu la valivu.";
    redirect(ADMIN_URL . 'pasar/');
}

try {
    // Ambil info foto terlebih dahulu
    $stmt = $pdo->prepare("SELECT foto FROM pasar WHERE id = ?");
    $stmt->execute([$id]);
    $pasar = $stmt->fetch();
    
    // Hapus data dari DB
    $stmt = $pdo->prepare("DELETE FROM pasar WHERE id = ?");
    $stmt->execute([$id]);
    
    // Hapus file foto jika ada
    if ($pasar && !empty($pasar['foto'])) {
        $foto_path = '../../assets/images/pasar/' . $pasar['foto'];
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }
    }
    
    $_SESSION['success'] = "Dadus Merkadu hamos ho susesu.";
} catch (PDOException $e) {
    $_SESSION['error'] = "Faila hamos dadus: " . $e->getMessage();
}

redirect(ADMIN_URL . 'pasar/');
?>