<?php
require_once "../config/config.php";
if (!isset($_SESSION['usernamepasien'])) {
    echo "<script>window.location='" . base_url('') . "';</script>";
} else {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Portal Pasien — Sistem Pakar Gizi Anak</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="../asset/datatable/css/datatables.css" rel="stylesheet">
    <link href="../asset/sweetalert/sweetalert.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/components.css">

    <style>
        /* ===== NAVBAR TOP ===== */
        .navbar-bg {
            background: linear-gradient(135deg, #1d4ed8, #3b82f6) !important;
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        .navbar-bg .brand-title {
            color: white;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-bg .brand-title i { font-size: 1.2rem; opacity: 0.9; }

        .main-navbar {
            background: white !important;
            box-shadow: 0 1px 8px rgba(0,0,0,0.08) !important;
            border-bottom: 1px solid #e2e8f0;
        }

        .main-navbar .nav-link-user img {
            width: 34px;
            height: 34px;
            border: 2px solid #3b82f6;
        }

        /* ===== SIDEBAR ===== */
        .main-sidebar {
            background: #0f172a !important;
            width: 250px;
            box-shadow: 3px 0 15px rgba(0,0,0,0.2);
        }

        #sidebar-wrapper { background: transparent !important; padding-top: 0; }

        /* Profile card */
        .sidebar-profile {
            padding: 20px 16px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            margin-bottom: 8px;
            text-align: center;
        }

        .sidebar-profile .avatar {
            width: 56px; height: 56px;
            border-radius: 50%;
            border: 2px solid rgba(255,255,255,0.5);
            margin: 0 auto 10px;
            display: block;
        }

        .sidebar-profile .profile-name {
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .sidebar-profile .profile-role {
            color: rgba(255,255,255,0.7);
            font-size: 0.72rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(255,255,255,0.15);
            padding: 2px 10px;
            border-radius: 20px;
            margin-top: 4px;
        }

        .sidebar-section-label {
            padding: 14px 20px 6px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #475569;
        }

        .sidebar-menu > li > a {
            display: flex !important;
            align-items: center;
            gap: 12px;
            padding: 11px 20px !important;
            color: #94a3b8 !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            border-radius: 8px !important;
            margin: 2px 10px !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
        }

        .sidebar-menu > li > a:hover {
            background: rgba(255,255,255,0.07) !important;
            color: white !important;
        }

        .sidebar-menu > li > a i {
            width: 20px;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .sidebar-menu > li.active > a,
        .sidebar-menu > li > a.active {
            background: linear-gradient(135deg, rgba(37,99,235,0.25), rgba(59,130,246,0.15)) !important;
            color: #93c5fd !important;
            border-left: 3px solid #3b82f6 !important;
        }

        .sidebar-menu > li.active > a i { color: #93c5fd !important; }
        .sidebar-menu > li > a:hover i { color: #bfdbfe !important; }

        .sidebar-divider {
            height: 1px;
            background: #1e293b;
            margin: 8px 16px;
        }

        .sidebar-menu > li.menu-logout > a { color: #f87171 !important; }
        .sidebar-menu > li.menu-logout > a:hover {
            background: rgba(239,68,68,0.1) !important;
            color: #fca5a5 !important;
        }

        .sidebar-brand { display: none !important; }
    </style>
</head>
<body>
<div id="app">
    <div class="main-wrapper main-wrapper-1">

        <!-- Top Bar -->
        <div class="navbar-bg">
            <div class="brand-title">
                <i class="fas fa-heartbeat"></i>
                Portal Pasien — Gizi Anak
            </div>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg main-navbar">
            <form class="form-inline mr-auto">
                <ul class="navbar-nav mr-3">
                    <li>
                        <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg">
                            <i class="fas fa-bars"></i>
                        </a>
                    </li>
                </ul>
            </form>
            <ul class="navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                        <img alt="avatar" src="<?= base_url() ?>/asset/assets/img/avatar_0.png" class="rounded-circle mr-1">
                        <div class="d-sm-none d-lg-inline-block">
                            <?= htmlspecialchars($_SESSION['usernamepasien'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <div class="dropdown-header">
                            <i class="fas fa-user-injured mr-1"></i>
                            <?= htmlspecialchars($_SESSION['nama_pasien'] ?? $_SESSION['usernamepasien'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="<?= base_url('auth/logout.php') ?>" class="dropdown-item has-icon text-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <div class="main-sidebar">
            <aside id="sidebar-wrapper">

                <!-- Profile Card -->
                <div class="sidebar-profile">
                    <img src="<?= base_url() ?>/asset/assets/img/avatar_0.png" class="avatar" alt="avatar">
                    <div class="profile-name">
                        <?= htmlspecialchars($_SESSION['nama_pasien'] ?? $_SESSION['usernamepasien'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div class="profile-role"><i class="fas fa-user-injured"></i> Pasien</div>
                </div>

                <!-- Menu -->
                <ul class="sidebar-menu" style="padding: 0; list-style: none;">
                    <div class="sidebar-section-label">Menu Utama</div>

                    <li>
                        <a href="../Dashboard/indexpasien.php">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="../pasien/indexpasien.php">
                            <i class="fas fa-id-card"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>

                    <div class="sidebar-section-label">Informasi</div>

                    <li>
                        <a href="../penyakit/indexpasien.php">
                            <i class="fas fa-virus"></i>
                            <span>Info Penyakit</span>
                        </a>
                    </li>
                    <li>
                        <a href="../gejala/indexpasien.php">
                            <i class="fas fa-list-ul"></i>
                            <span>Daftar Gejala</span>
                        </a>
                    </li>

                    <div class="sidebar-section-label">Diagnosa</div>

                    <li>
                        <a href="../diagnosa/indexpasien.php">
                            <i class="fas fa-stethoscope"></i>
                            <span>Mulai Diagnosa</span>
                        </a>
                    </li>

                    <div class="sidebar-divider"></div>

                    <li class="menu-logout">
                        <a href="../auth/logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                </ul>

            </aside>
        </div>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery.nicescroll@3.7.6/dist/jquery.nicescroll.min.js"></script>
        <script src="<?= base_url() ?>/asset/assets/js/stisla.js"></script>
        <script src="../asset/datatable/js/datatables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9.15.2/dist/sweetalert2.all.min.js"></script>
        <script src="../asset/sweetalert/sweetalert.min.js"></script>
        <script src="<?= base_url() ?>/asset/assets/js/scripts.js"></script>
        <script src="<?= base_url() ?>/asset/assets/js/custom.js"></script>
        <script src="<?= base_url() ?>/asset/assets/chartjs/Chart.js"></script>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const path = window.location.pathname;
            document.querySelectorAll('.sidebar-menu a').forEach(function(link) {
                if (link.href && path.includes(link.getAttribute('href').replace('..', ''))) {
                    link.closest('li').classList.add('active');
                }
            });
        });
        </script>
<?php } ?>
