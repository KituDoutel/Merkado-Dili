<?php
require_once '../../includes/auth.php';
requireLogin();

// Ambil semua data pasar
$stmt = $pdo->query("SELECT * FROM pasar ORDER BY nama_pasar ASC");
$pasar_list = $stmt->fetchAll();

include '../partials/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0 fw-bold">Lista Merkadu</h5>
        <a href="tambah.php" class="btn btn-danger">
            <i class="fas fa-plus me-1"></i>Aumenta Merkadu
        </a>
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
                            <th>Foto</th>
                            <th>Naran Merkadu</th>
                            <th>Tipu</th>
                            <th>Enderesu</th>
                            <th>Oráriu Loke</th>
                            <th>Koordinadas</th>
                            <th>Aksaun</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pasar_list)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Seidauk iha Dadus Merkadu.</td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $no = 1;
                            foreach ($pasar_list as $pasar): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if(!empty($pasar['foto'])): ?>
                                        <img src="<?php echo SITE_URL; ?>assets/images/pasar/<?php echo $pasar['foto']; ?>" alt="Foto" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 5px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-danger"><?php echo e($pasar['nama_pasar']); ?></td>
                                <td>
                                    <span class="badge <?php echo badgeJenisMerkadu($pasar['jenis'] ?? 'tradisional'); ?>">
                                        <?php echo labelJenisMerkadu($pasar['jenis'] ?? 'tradisional'); ?>
                                    </span>
                                </td>
                                <td><?php echo e($pasar['alamat']); ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo e($pasar['jam_buka']); ?></span></td>
                                <td>
                                    <small class="text-muted">
                                        Lat: <?php echo $pasar['latitude']; ?><br>
                                        Lng: <?php echo $pasar['longitude']; ?>
                                    </small>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $pasar['id']; ?>" class="btn btn-sm btn-dark me-1" title="Hadia">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="hapus.php?id=<?php echo $pasar['id']; ?>" class="btn btn-sm btn-danger btn-delete" title="Hamoos" onclick="return confirm('Ita hakarak hamoos dadus ne\'e?');">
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