<?php
require_once 'includes/functions.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subjek = sanitize($_POST['subjek'] ?? '');
    $pesan = sanitize($_POST['pesan'] ?? '');
    
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = "Tenke prienxe Naran.";
    }
    
    if (empty($email)) {
        $errors[] = "Tenke prienxe Email.";
    } elseif (!isValidEmail($email)) {
        $errors[] = "Format email la valivu.";
    }
    
    if (empty($subjek)) {
        $errors[] = "Tenke prienxe Asuntu.";
    }
    
    if (empty($pesan)) {
        $errors[] = "Tenke prienxe Mensajen.";
    } elseif (strlen($pesan) < 10) {
        $errors[] = "Mensajen pelumenus karáktér 10.";
    }
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO kontak_mensajen (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nama, $email, $subjek, $pesan]);
            $success = "Ita-nia mensajen haruka ona. Obrigadu tamba kontaktu ami!";
            $_POST = [];
        } catch (PDOException $e) {
            $error = "La bele haruka mensajen agora. Favor koko fali depois.";
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'partials/header.php';
?>

<!-- Page Header -->
<section class="hero-section-mini position-relative overflow-hidden py-5 d-flex align-items-center">
    <div class="hero-bg"></div>
    <div class="container position-relative" style="z-index: 2;">
        <h1 class="display-4 fw-bold text-white">Kontaktu Ami</h1>
        <p class="lead text-white-50">Iha pergunta ka sujestaun? Haruka mensajen mai ami.</p>
    </div>
</section>

<style>
.hero-section-mini {
    min-height: 250px;
    background-color: #000;
}
.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('assets/images/hero-bg.png');
    background-size: cover;
    background-position: center;
    filter: blur(5px) brightness(0.3);
    animation: heroZoom 15s infinite alternate ease-in-out;
}

@keyframes heroZoom {
    from { transform: scale(1); }
    to { transform: scale(1.1); }
}
</style>

<!-- Contact Form -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" novalidate>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Naran Kompletu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" 
                                       value="<?php echo e($_POST['nama'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo e($_POST['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subjek" class="form-label">Asuntu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subjek" name="subjek" 
                                       value="<?php echo e($_POST['subjek'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="pesan" class="form-label">Mensajen <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="pesan" name="pesan" rows="5" required><?php echo e($_POST['pesan'] ?? ''); ?></textarea>
                                <div class="form-text">Pelumenus karáktér 10.</div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Haruka Mensajen
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="row mt-5">
                    <div class="col-md-4 text-center mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <i class="fas fa-map-marker-alt fa-3x text-danger mb-3"></i>
                                <h5>Enderesu</h5>
                                <p class="text-muted">Jl. Raya Comoro<br>Sidade Dili, Timor-Leste</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <i class="fas fa-phone fa-3x text-danger mb-3"></i>
                                <h5>Telefone</h5>
                                <p class="text-muted">+670 78280480<br>+670 78280480</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <i class="fas fa-envelope fa-3x text-danger mb-3"></i>
                                <h5>Email</h5>
                                <p class="text-muted">akitudoutel24@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>