<?php
require_once '../../includes/auth.php';
requireLogin();

$stmt = $pdo->query("SELECT * FROM kontak_mensajen ORDER BY created_at DESC");
$mensajen_list = $stmt->fetchAll();

$belum_dibaca = count(array_filter($mensajen_list, fn($m) => !$m['dibaca']));

include '../partials/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0 fw-bold">Mensajen Kontaktu</h5>
            <?php if ($belum_dibaca > 0): ?>
                <small class="text-muted"><?php echo $belum_dibaca; ?> mensajen foun seidauk lee</small>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card shadow border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Data/Hora</th>
                            <th>Naran</th>
                            <th>Email</th>
                            <th>Asuntu</th>
                            <th>Estadu</th>
                            <th>Aksaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mensajen_list)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Seidauk iha mensajen kontaktu.</td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $no = 1;
                            foreach ($mensajen_list as $msg):
                            ?>
                            <tr class="<?php echo !$msg['dibaca'] ? 'table-warning' : ''; ?>">
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <small><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></small>
                                </td>
                                <td class="fw-bold"><?php echo e($msg['nama']); ?></td>
                                <td>
                                    <a href="mailto:<?php echo e($msg['email']); ?>"><?php echo e($msg['email']); ?></a>
                                </td>
                                <td><?php echo e($msg['subjek']); ?></td>
                                <td>
                                    <?php if ($msg['dibaca']): ?>
                                        <span class="badge bg-secondary">Lee ona</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Foun</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="lihat.php?id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-dark me-1" title="Lee">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="hapus.php?id=<?php echo $msg['id']; ?>" class="btn btn-sm btn-danger" title="Hamoos" onclick="return confirm('Ita hakarak hamoos mensajen ne\'e?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>
