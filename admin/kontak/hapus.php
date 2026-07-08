<?php
require_once '../../includes/auth.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "ID mensajen la valivu.";
    redirect(ADMIN_URL . 'kontak/');
}

try {
    $stmt = $pdo->prepare("DELETE FROM kontak_mensajen WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Mensajen hamos ho susesu.";
} catch (PDOException $e) {
    $_SESSION['error'] = "Faila hamos mensajen: " . $e->getMessage();
}

redirect(ADMIN_URL . 'kontak/');
?>
