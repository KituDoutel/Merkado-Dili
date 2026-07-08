<?php
require_once '../../includes/auth.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "ID merkadu la valivu.";
    redirect(ADMIN_URL . 'pasar/');
}

// Ambil data pasar
$stmt = $pdo->prepare("SELECT * FROM pasar WHERE id = ?");
$stmt->execute([$id]);
$pasar = $stmt->fetch();

if (!$pasar) {
    $_SESSION['error'] = "Dadus Merkadu lahetan.";
    redirect(ADMIN_URL . 'pasar/');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pasar = sanitize($_POST['nama_pasar'] ?? '');
    $jenis = in_array($_POST['jenis'] ?? '', ['tradisional', 'modern']) ? $_POST['jenis'] : 'tradisional';
    $alamat = sanitize($_POST['alamat'] ?? '');
    $latitude = filter_var($_POST['latitude'] ?? 0, FILTER_VALIDATE_FLOAT);
    $longitude = filter_var($_POST['longitude'] ?? 0, FILTER_VALIDATE_FLOAT);
    $jam_buka = sanitize($_POST['jam_buka'] ?? '06:00 - 18:00');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    
    $errors = [];
    
    if (empty($nama_pasar)) $errors[] = "Naran Merkadu tenke prienxe.";
    if (empty($alamat)) $errors[] = "Enderesu tenke prienxe.";
    if (!$latitude || $latitude < -90 || $latitude > 90) $errors[] = "Latitude la valivu.";
    if (!$longitude || $longitude < -180 || $longitude > 180) $errors[] = "Longitude la valivu.";
    
    $foto_name = $pasar['foto'] ?? null;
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
                // Delete old foto
                if (!empty($pasar['foto']) && file_exists($upload_dir . $pasar['foto'])) {
                    unlink($upload_dir . $pasar['foto']);
                }
                $foto_name = $new_filename;
            } else {
                $errors[] = "Faila upload foto foun.";
            }
        } else {
            $errors[] = "Format foto la valivu (Tenke JPG, PNG, WEBP, ka GIF).";
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE pasar SET nama_pasar = ?, jenis = ?, alamat = ?, latitude = ?, longitude = ?, jam_buka = ?, deskripsi = ?, foto = ? WHERE id = ?");
            $stmt->execute([$nama_pasar, $jenis, $alamat, $latitude, $longitude, $jam_buka, $deskripsi, $foto_name, $id]);
            
            $_SESSION['success'] = "Dadus Merkadu Hadia ho susesu.";
            redirect(ADMIN_URL . 'pasar/');
        } catch (PDOException $e) {
            $errors[] = "Faila hadia dadus: " . $e->getMessage();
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
                    <h5 class="mb-0">Formuláriu Hadia Merkadu</h5>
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
                                   value="<?php echo e($pasar['nama_pasar']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Tipu Merkadu <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis" name="jenis" required>
                                <option value="tradisional" <?php echo ($pasar['jenis'] ?? 'tradisional') === 'tradisional' ? 'selected' : ''; ?>>Merkadu Tradisionál</option>
                                <option value="modern" <?php echo ($pasar['jenis'] ?? '') === 'modern' ? 'selected' : ''; ?>>Merkadu Modernu</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Enderesu <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" required><?php echo e($pasar['alamat']); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="latitude" class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control" id="latitude" name="latitude" 
                                       value="<?php echo $pasar['latitude']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="longitude" class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" class="form-control" id="longitude" name="longitude" 
                                       value="<?php echo $pasar['longitude']; ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="jam_buka" class="form-label">Oráriu Loke</label>
                            <input type="text" class="form-control" id="jam_buka" name="jam_buka" 
                                   value="<?php echo e($pasar['jam_buka']); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto / Imaxe Merkadu (Husik mamuk se la troka)</label>
                            <?php if(!empty($pasar['foto'])): ?>
                                <div class="mb-2">
                                    <img src="<?php echo SITE_URL; ?>assets/images/pasar/<?php echo $pasar['foto']; ?>" alt="Foto Merkadu" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <div class="form-text">Favór hatama imaxe ho formatu JPG, PNG, WEBP, ka GIF.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskrisaun</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?php echo e($pasar['deskripsi']); ?></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-save me-1"></i>Hadia Dadus
                            </button>
                            <a href="index.php" class="btn btn-dark">
                                <i class="fas fa-times me-1"></i>Kansela
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>