<?php
require_once __DIR__ . '/../includes/functions.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema Informasaun Merkado Dili - Temukan lokasi pasar tradisional dan modern di Kota Dili, Timor-Leste">
    <meta name="keywords" content="Pasar Dili, Timor-Leste, Pasar Tradisional, Pasar Modern, Belanja Dili">
    <meta name="author" content="Sistema Informasaun Merkado Dili">

    <title><?php echo SITE_NAME; ?></title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png">
    <style>
        .navbar-logo {
            height: 45px;
            width: 45px;
            object-fit: contain;
            border-radius: 50%;
            background: white;
            padding: 3px;
            margin-right: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 1.1rem;
        }
        .navbar {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 15px 0;
            backdrop-filter: blur(10px);
        }
        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(227, 38, 54, 0.95) !important; /* TL Red with opacity */
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .nav-link {
            font-weight: 500;
            padding: 8px 16px !important;
            margin: 0 2px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-1px);
        }
        .nav-link.active {
            background: rgba(255,255,255,0.2);
        }
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #e32636;
                margin-top: 15px;
                padding: 20px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            }
        }
    </style>
    <script>
        (function () {
            try {
                var nav = performance.getEntriesByType('navigation')[0];
                var isReload = nav && nav.type === 'reload';
                var isFirstVisit = !sessionStorage.getItem('merkado_site_loaded');
                window.__showPageLoader = isReload || isFirstVisit;
                if (window.__showPageLoader) {
                    sessionStorage.setItem('merkado_site_loaded', '1');
                    document.documentElement.classList.add('show-page-loader');
                }
            } catch (e) {
                window.__showPageLoader = false;
            }
        })();
    </script>
</head>

<body>
    <!-- Page Loader -->
    <div id="pageLoader" class="page-loader" aria-hidden="true">
        <div class="page-loader-inner">
            <div class="page-loader-logo-wrap">
                <div class="page-loader-ring"></div>
                <div class="page-loader-ring page-loader-ring-2"></div>
                <img src="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png" alt="Merkado Dili" class="page-loader-logo">
            </div>
            <h2 class="page-loader-title"><?php echo SITE_NAME; ?></h2>
            <div class="page-loader-bar">
                <div class="page-loader-bar-fill"></div>
            </div>
            <p class="page-loader-text">Karrega...</p>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-tl sticky-top shadow-sm" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <img src="<?php echo SITE_URL; ?>assets/images/Merkado_Dili.png" alt="Logo" class="navbar-logo">
                <span class="d-none d-sm-inline"><?php echo SITE_NAME; ?></span>
                <span class="d-inline d-sm-none">Merkadu Dili</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">
                            <i class="fas fa-home me-1"></i> Varanda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>about.php">
                            <i class="fas fa-info-circle me-1"></i> Kona-ba
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>contact.php">
                            <i class="fas fa-envelope me-1"></i> Kontaktu
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main></main>