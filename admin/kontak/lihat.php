<?php
require_once '../../includes/auth.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "ID mensajen la valivu.";
    redirect(ADMIN_URL . 'kontak/');
}

$stmt = $pdo->prepare("SELECT * FROM kontak_mensajen WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) {
    $_SESSION['error'] = "Mensajen la hetan.";
    redirect(ADMIN_URL . 'kontak/');
}

if (!$msg['dibaca']) {
    $stmt = $pdo->prepare("UPDATE kontak_mensajen SET dibaca = 1 WHERE id = ?");
    $stmt->execute([$id]);
    $msg['dibaca'] = 1;
}

include '../partials/header.php';
?>

<div class="container-fluid">
    <div class="mb-4">
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Fila ba Lista
        </a>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-danger">
                <i class="fas fa-envelope-open-text me-2"></i><?php echo e($msg['subjek']); ?>
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Naran</p>
                    <p class="fw-bold"><?php echo e($msg['nama']); ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Email</p>
                    <p><a href="mailto:<?php echo e($msg['email']); ?>"><?php echo e($msg['email']); ?></a></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Data/Hora</p>
                    <p><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></p>
                </div>
            </div>
            <hr>
            <p class="mb-1 text-muted small">Mensajen</p>
            <div class="bg-light p-3 rounded">
                <?php echo nl2br(e($msg['pesan'])); ?>
            </div>
        </div>
        <div class="card-footer bg-white d-flex justify-content-between">
            <a href="mailto:<?php echo e($msg['email']); ?>?subject=Re: <?php echo rawurlencode($msg['subjek']); ?>" class="btn btn-danger">
                <i class="fas fa-reply me-1"></i>Respon via Email
            </a>
            <a href="hapus.php?id=<?php echo $msg['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Ita hakarak hamoos mensajen ne\'e?');">
                <i class="fas fa-trash me-1"></i>Hamoos
            </a>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>
