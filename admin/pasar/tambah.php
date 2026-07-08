<?php
require_once '../../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pasar = sanitize($_POST['nama_pasar'] ?? '');
    $jenis = in_array($_POST['jenis'] ?? '', ['tradisional', 'modern']) ? $_POST['jenis'] : 'tradisional';
    $alamat = sanitize($_POST['alamat'] ?? '');
    $latitude = filter_var($_POST['latitude'] ?? 0, FILTER_VALIDATE_FLOAT);
    $longitude = filter_var($_POST['longitude'] ?? 0, FILTER_VALIDATE_FLOAT);
    $jam_buka = sanitize($_POST['jam_buka'] ?? '06:00 - 18:00');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    
    $errors = [];
    
    if (empty($nama_pasar)) $errors[] = "Tenke prienxe Naran merkadu.";
    if (empty($alamat)) $errors[] = "Tenke prienxe Enderesu.";
    if (!$latitude || $latitude < -90 || $latitude > 90) $errors[] = "Latitude la valivu.";
    if (!$longitude || $longitude < -180 || $longitude > 180) $errors[] = "Longitude la valivu.";
    
    $foto_name = null;
    if (empty($errors) && isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $upload_dir = '../../assets/images/pasar/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $new_filename = time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $new_filename)) {
                $foto_name = $new_filename;
            } else {
                $errors[] = "Faila upload foto.";
            }
        } else {
            $errors[] = "Format foto la valivu (Tenke JPG, PNG, WEBP, ka GIF).";
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO pasar (nama_pasar, jenis, alamat, latitude, longitude, jam_buka, deskripsi, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_pasar, $jenis, $alamat, $latitude, $longitude, $jam_buka, $deskripsi, $foto_name]);
            
            $_SESSION['success'] = "Dadus Merkadu Aumenta ho susesu.";
            redirect(ADMIN_URL . 'pasar/');
        } catch (PDOException $e) {
            $errors[] = "Faila rai dadus: " . $e->getMessage();
        }
    }
}

include '../partials/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Formuláriu Aumenta Merkadu</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nama_pasar" class="form-label">Naran Merkadu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_pasar" name="nama_pasar" 
                                   value="<?php echo e($_POST['nama_pasar'] ?? ''); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Tipu Merkadu <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis" name="jenis" required>
                                <option value="tradisional" <?php echo ($_POST['jenis'] ?? 'tradisional') === 'tradisional' ? 'selected' : ''; ?>>Merkadu Tradisionál</option>
                                <option value="modern" <?php echo ($_POST['jenis'] ?? '') === 'modern' ? 'selected' : ''; ?>>Merkadu Modernu</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Enderesu <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required><?php echo e($_POST['alamat'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control" id="latitude" name="latitude" 
                                       value="<?php echo e($_POST['latitude'] ?? -8.5569); ?>" required>
                                <div class="form-text">Ezemplu: -8.5569 (Dili)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control" id="longitude" name="longitude" 
                                       value="<?php echo e($_POST['longitude'] ?? 125.5606); ?>" required>
                                <div class="form-text">Ezemplu: 125.5606 (Dili)</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jam_buka" class="form-label">Oráriu Loke</label>
                            <input type="text" class="form-control" id="jam_buka" name="jam_buka" 
                                   value="<?php echo e($_POST['jam_buka'] ?? '06:00 - 18:00'); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto / Imaxe Merkadu</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <div class="form-text">Favór hatama imaxe ho formatu JPG, PNG, WEBP, ka GIF.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskrisaun</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo e($_POST['deskripsi'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save me-1"></i>Rai Dadus
                            </button>
                            <a href="index.php" class="btn btn-dark">
                                <i class="fas fa-times me-1"></i>Kansela
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0 fw-bold">Matadalan Koordinadas</h5>
                </div>
                <div class="card-body">
                    <p>Ita bele foti koordinadas husi:</p>
                    <ul>
                        <li>Google Maps: Klik loos iha lokalizasaun, hili koordinadas</li>
                        <li>OpenStreetMap: Klik loos, hili "Show address"</li>
                    </ul>
                    <p class="mb-0"><strong>Koordinadas Dili:</strong></p>
                    <ul>
                        <li>Latitude: -8.5569</li>
                        <li>Longitude: 125.5606</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>