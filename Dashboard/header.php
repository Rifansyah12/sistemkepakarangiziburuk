<?php
require_once "../config/config.php";
if (!isset($_SESSION['username'])) {
    echo "<script>window.location='" . base_url('') . "';</script>";
} else {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Sistem Pakar Gizi Anak</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="../asset/datatable/css/datatables.css" rel="stylesheet">
    <link href="../asset/sweetalert/sweetalert.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/components.css">
    <style>
        /* ── TOP BAR ── */
        .navbar-bg {
            background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 100%) !important;
            height: 60px;
            display: flex; align-items: center;
            padding: 0 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.25);
        }
        .navbar-bg .brand-mark {
            display: flex; align-items: center; gap: 10px;
            color: #e0e7ff;
            font-weight: 700; font-size: 0.95rem; letter-spacing: 0.2px;
        }
        .navbar-bg .brand-mark .dot {
            width: 32px; height: 32px; border-radius: 8px;
            background: rgba(129,140,248,0.25);
            border: 1px solid rgba(129,140,248,0.4);
            display: flex; align-items: center; justify-content: center;
        }
        .navbar-bg .brand-mark .dot i { font-size: 0.9rem; color: #a5b4fc; }

        /* ── TOP NAVBAR ── */
        .main-navbar {
            background: #ffffff !important;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07) !important;
            border-bottom: 1px solid #f1f5f9;
        }
        .main-navbar .nav-link-user img { border: 2px solid #818cf8; }

        /* ── SIDEBAR ── */
        .main-sidebar {
            background: #0f0f1a !important;
            width: 252px;
            box-shadow: 2px 0 16px rgba(0,0,0,0.3);
        }
        #sidebar-wrapper { background: transparent !important; padding-top: 0 !important; }

        /* Profile block */
        .sb-profile {
            padding: 22px 16px 18px;
            background: linear-gradient(135deg, #1e1b4b, #3730a3);
            text-align: center;
        }
        .sb-profile img {
            width: 52px; height: 52px; border-radius: 50%;
            border: 2px solid rgba(165,180,252,0.5);
            margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;
        }
        .sb-profile .sb-name {
            color: #e0e7ff; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;
        }
        .sb-profile .sb-role {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(129,140,248,0.2);
            border: 1px solid rgba(129,140,248,0.3);
            color: #a5b4fc; font-size: 0.68rem; font-weight: 600;
            padding: 2px 10px; border-radius: 20px;
        }

        /* Section label */
        .sb-label {
            padding: 16px 18px 5px;
            font-size: 0.62rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.2px;
            color: #3f3f5a;
        }

        /* Menu items */
        .sidebar-menu { padding: 4px 0 !important; list-style: none !important; }
        .sidebar-menu > li > a {
            display: flex !important; align-items: center; gap: 11px;
            padding: 10px 18px !important;
            color: #64748b !important;
            font-size: 0.845rem !important; font-weight: 500 !important;
            border-radius: 9px !important;
            margin: 1px 10px !important;
            transition: all .18s ease !important;
            text-decoration: none !important;
        }
        .sidebar-menu > li > a i {
            width: 18px; text-align: center;
            font-size: 0.88rem; flex-shrink: 0;
            color: #475569;
            transition: color .18s;
        }
        .sidebar-menu > li > a:hover {
            background: rgba(99,102,241,0.08) !important;
            color: #a5b4fc !important;
        }
        .sidebar-menu > li > a:hover i { color: #818cf8 !important; }

        /* Active */
        .sidebar-menu > li.active > a {
            background: linear-gradient(90deg, rgba(99,102,241,0.18), rgba(99,102,241,0.06)) !important;
            color: #c7d2fe !important;
            border-left: 3px solid #6366f1 !important;
            padding-left: 15px !important;
        }
        .sidebar-menu > li.active > a i { color: #818cf8 !important; }

        /* Divider */
        .sb-divider { height: 1px; background: #1a1a2e; margin: 8px 14px; }

        /* Logout */
        .sb-logout > a { color: #f87171 !important; }
        .sb-logout > a i { color: #f87171 !important; }
        .sb-logout > a:hover {
            background: rgba(239,68,68,0.08) !important;
            color: #fca5a5 !important;
        }
        .sb-logout > a:hover i { color: #fca5a5 !important; }

        /* Hide old brand */
        .sidebar-brand { display: none !important; }

        /* ── MINI SIDEBAR (collapsed) ── */
        body.sidebar-mini .main-sidebar { width: 70px !important; }
        body.sidebar-mini .sb-profile { padding: 14px 8px !important; }
        body.sidebar-mini .sb-profile img {
            width: 38px !important; height: 38px !important;
            margin-bottom: 0 !important;
        }
        body.sidebar-mini .sb-name,
        body.sidebar-mini .sb-role,
        body.sidebar-mini .sb-label,
        body.sidebar-mini .sidebar-menu > li > a span,
        body.sidebar-mini .sb-divider + .sb-label { display: none !important; }
        body.sidebar-mini .sidebar-menu > li > a {
            justify-content: center !important;
            padding: 12px 8px !important;
            margin: 2px 6px !important;
            gap: 0 !important;
        }
        body.sidebar-mini .sidebar-menu > li > a i {
            width: auto !important; font-size: 1.1rem !important;
        }
        body.sidebar-mini .sidebar-menu > li.active > a {
            padding-left: 8px !important;
            border-left: none !important;
            border-radius: 9px !important;
            background: rgba(99,102,241,0.22) !important;
        }
        body.sidebar-mini .sb-divider { margin: 5px 8px !important; }
        body.sidebar-mini .sidebar-menu > li > a:hover {
            background: rgba(99,102,241,0.12) !important;
        }
    </style>
</head>
<body>
<div id="app">
<div class="main-wrapper main-wrapper-1">

    <!-- Top bar -->
    <div class="navbar-bg">
        <div class="brand-mark">
            <div class="dot"><i class="fas fa-heartbeat"></i></div>
            Sistem Pakar Gizi Anak
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg main-navbar">
        <form class="form-inline mr-auto">
            <ul class="navbar-nav mr-3">
                <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            </ul>
        </form>
        <ul class="navbar-nav navbar-right">
            <li class="dropdown">
                <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                    <img alt="avatar" src="<?= base_url() ?>/asset/assets/img/avatar_0.png" class="rounded-circle mr-1">
                    <div class="d-sm-none d-lg-inline-block">
                        <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">
                            <i class="fas fa-user-circle mr-1 text-indigo"></i>
                            <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
                        </h6>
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

            <div class="sb-profile">
                <img src="<?= base_url() ?>/asset/assets/img/avatar_0.png" alt="avatar">
                <div class="sb-name"><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="sb-role"><i class="fas fa-shield-alt"></i> Administrator</div>
            </div>

            <ul class="sidebar-menu">
                <div class="sb-label">Menu Utama</div>
                <li>
                    <a href="../Dashboard/index.php">
                        <i class="fas fa-th-large"></i><span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="../pasien/index.php">
                        <i class="fas fa-users"></i><span>Data Pasien</span>
                    </a>
                </li>

                <div class="sb-label">Manajemen Data</div>
                <li>
                    <a href="../penyakit/index.php">
                        <i class="fas fa-virus"></i><span>Data Penyakit</span>
                    </a>
                </li>
                <li>
                    <a href="../gejala/index.php">
                        <i class="fas fa-clipboard-list"></i><span>Data Gejala</span>
                    </a>
                </li>

                <div class="sb-label">Diagnosa</div>
                <li>
                    <a href="../diagnosa/index.php">
                        <i class="fas fa-stethoscope"></i><span>Input Diagnosa</span>
                    </a>
                </li>
                <li>
                    <a href="../hasil/index.php">
                        <i class="fas fa-notes-medical"></i><span>Hasil Diagnosa</span>
                    </a>
                </li>

                <div class="sb-divider"></div>
                <li class="sb-logout">
                    <a href="../auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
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
    document.addEventListener('DOMContentLoaded', function () {
        const path = window.location.pathname;
        document.querySelectorAll('.sidebar-menu > li > a').forEach(function (a) {
            const href = a.getAttribute('href') || '';
            if (href !== '#' && path.includes(href.replace('../', '/'))) {
                a.closest('li').classList.add('active');
            }
        });
    });
    </script>
<?php } ?>
