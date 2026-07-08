<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../includes/functions.php';

// Cek login untuk halaman admin
if (!isLoggedIn() && basename($_SERVER['PHP_SELF']) != 'index.php') {
    redirect(ADMIN_URL . 'index.php');
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --tl-red: #e32636;
            --tl-black: #000000;
        }
        
        body {
            overflow-x: hidden;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            width: var(--sidebar-width);
            padding: 0;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
            background: linear-gradient(180deg, var(--tl-red) 0%, var(--tl-black) 100%);
            transition: all 0.3s;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 25px;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            border-left: 5px solid #ffc107;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f4f6f9;
        }
        
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 99;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 15px 30px;
        }
        
        .content-body {
            padding: 30px;
            padding-bottom: 70px; /* Space for fixed footer */
            flex: 1;
        }
        
        .logo-admin {
            width: 70px;
            height: 70px;
            object-fit: contain;
            border-radius: 50%;
            background: white;
            padding: 5px;
            border: 3px solid rgba(255,255,255,0.2);
        }

        .admin-footer {
            position: fixed;
            bottom: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 90;
            background: white;
            padding: 15px 30px;
            border-top: 1px solid #dee2e6;
            color: #6c757d;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .admin-footer {
                left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="position-sticky pt-4">
            <div class="text-center mb-4">
                <img src="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png" alt="Logo" class="logo-admin mb-3">
                <h6 class="text-white fw-bold">ADMIN PANEL</h6>
                <div class="px-3">
                    <div class="badge bg-warning text-dark w-100 py-2">
                        <i class="fas fa-user-circle me-1"></i> <?php echo e($_SESSION['admin_nama'] ?? 'Admin'); ?>
                    </div>
                </div>
            </div>
            <hr class="mx-3 text-white-50">
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>dashboard.php">
                        <i class="fas fa-tachometer-alt me-2 text-warning"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/pasar/') !== false ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>pasar/">
                        <i class="fas fa-store-alt me-2 text-warning"></i>Dadus Merkadu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/kontak/') !== false ? 'active' : ''; ?>" href="<?php echo ADMIN_URL; ?>kontak/">
                        <i class="fas fa-envelope me-2 text-warning"></i>Mensajen Kontaktu
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <hr class="mx-3 text-white-50">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>" target="_blank">
                        <i class="fas fa-external-link-alt me-2 text-info"></i>Haree Website
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white-50" href="<?php echo ADMIN_URL; ?>logout.php">
                        <i class="fas fa-sign-out-alt me-2 text-danger"></i>Sair (Logout)
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Sticky Header -->
        <header class="admin-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <?php
                $titles = [
                    'dashboard.php' => '<i class="fas fa-tachometer-alt me-2 text-danger"></i>Dashboard',
                    'index.php' => strpos($_SERVER['REQUEST_URI'], '/kontak/') !== false
                        ? '<i class="fas fa-envelope me-2 text-danger"></i>Mensajen Kontaktu'
                        : '<i class="fas fa-store-alt me-2 text-danger"></i>Jestaun Dadus Merkadu',
                    'lihat.php' => '<i class="fas fa-envelope-open-text me-2 text-danger"></i>Detallu Mensajen',
                    'tambah.php' => '<i class="fas fa-plus-circle me-2 text-danger"></i>Aumenta Merkadu Foun',
                    'edit.php' => '<i class="fas fa-edit me-2 text-danger"></i>Hadia Dadus Merkadu'
                ];
                echo $titles[$current_page] ?? 'Admin Panel';
                ?>
            </h5>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3 d-none d-md-inline"><?php echo date('l, d F Y'); ?></span>
                <div class="vr me-3 d-none d-md-inline"></div>
                <a href="<?php echo ADMIN_URL; ?>logout.php" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </header>
        
        <!-- Content Body -->
        <div class="content-body">