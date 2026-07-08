<?php
require_once '../includes/auth.php';
requireLogin();

// Ambil statistik
$total_pasar = $pdo->query("SELECT COUNT(*) FROM pasar")->fetchColumn();
$pasar_tradisional = $pdo->query("SELECT COUNT(*) FROM pasar WHERE jenis = 'tradisional'")->fetchColumn();
$pasar_modern = $pdo->query("SELECT COUNT(*) FROM pasar WHERE jenis = 'modern'")->fetchColumn();

include 'partials/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 fw-bold">Dashboard Admin</h2>
        </div>
    </div>
    
    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-danger text-white shadow border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold">Totál Merkadu</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $total_pasar; ?></h2>
                        </div>
                        <i class="fas fa-store fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-dark shadow border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold">Merkadu Tradisionál</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $pasar_tradisional; ?></h2>
                        </div>
                        <i class="fas fa-shopping-basket fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-dark text-white shadow border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title fw-bold">Merkadu Modernu</h6>
                            <h2 class="mb-0 fw-bold"><?php echo $pasar_modern; ?></h2>
                        </div>
                        <i class="fas fa-building fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Aksaun Lalais</h5>
                </div>
                <div class="card-body">
                    <a href="pasar/tambah.php" class="btn btn-danger me-2">
                        <i class="fas fa-plus me-1"></i>Aumenta Merkadu Foun
                    </a>
                    <a href="pasar/" class="btn btn-dark">
                        <i class="fas fa-list me-1"></i>Jestaun Dadus Merkadu
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Markets -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Merkadu Foun Liu</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Naran Merkadu</th>
                                    <th>Tipu</th>
                                    <th>Enderesu</th>
                                    <th>Oráriu Loke</th>
                                    <th>Data Kria</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM pasar ORDER BY created_at DESC LIMIT 5");
                                $no = 1;
                                while ($row = $stmt->fetch()):
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td class="fw-bold text-danger"><?php echo e($row['nama_pasar']); ?></td>
                                    <td>
                                        <span class="badge <?php echo badgeJenisMerkadu($row['jenis'] ?? 'tradisional'); ?>">
                                            <?php echo labelJenisMerkadu($row['jenis'] ?? 'tradisional'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo e($row['alamat']); ?></td>
                                    <td><span class="badge bg-warning text-dark"><?php echo e($row['jam_buka']); ?></span></td>
                                    <td class="text-muted"><?php echo formatTanggal($row['created_at']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>