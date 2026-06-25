<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['username'])) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Sistem Pakar Gizi Anak</title>

    <!-- Bootstrap & FontAwesome via CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Stisla local assets -->
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/components.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/datatable/css/datatables.css">

    <style>
        /* ── FIX HORIZONTAL SCROLL ── */
        html, body { overflow-x: hidden; max-width: 100%; }
        #app, .main-wrapper { overflow-x: hidden; }
        .main-sidebar, #sidebar-wrapper { overflow-x: hidden; }
        .main-content, .main-footer { overflow-x: hidden; }

        /* ── SIDEBAR DARK THEME ── */
        .main-sidebar {
            background: #0f0f1a !important;
            box-shadow: 2px 0 16px rgba(0,0,0,0.35) !important;
        }
        #sidebar-wrapper { background: transparent !important; }

        /* Profile block */
        .sidebar-user {
            padding: 20px 14px 14px;
            background: linear-gradient(135deg, #1e1b4b, #3730a3);
            text-align: center;
            transition: all .3s ease;
        }
        .sidebar-user .user-avatar {
            width: 52px; height: 52px; border-radius: 50%;
            border: 2px solid rgba(165,180,252,0.5);
            margin: 0 auto 10px; display: block;
            transition: all .3s ease;
        }
        .sidebar-user .user-name {
            color: #e0e7ff; font-size: 0.84rem; font-weight: 600; margin-bottom: 4px;
            white-space: nowrap; overflow: hidden; transition: all .3s;
        }
        .sidebar-user .user-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(129,140,248,0.2); border: 1px solid rgba(129,140,248,0.3);
            color: #a5b4fc; font-size: 0.67rem; font-weight: 600;
            padding: 2px 10px; border-radius: 20px;
            white-space: nowrap; overflow: hidden; transition: all .3s;
        }

        /* Menu items */
        .sidebar-menu > li.menu-header {
            padding: 14px 18px 4px !important;
            font-size: 0.62rem !important; font-weight: 700 !important;
            text-transform: uppercase; letter-spacing: 1.2px;
            color: #3f3f5a !important;
        }
        .sidebar-menu > li > a {
            display: flex !important; align-items: center; gap: 10px;
            padding: 10px 16px !important;
            color: #64748b !important;
            font-size: 0.845rem !important; font-weight: 500 !important;
            border-radius: 8px !important;
            margin: 1px 8px !important;
            transition: all .18s ease !important;
            text-decoration: none !important;
        }
        .sidebar-menu > li > a i {
            width: 20px; text-align: center; font-size: 0.9rem;
            color: #475569; transition: color .18s; flex-shrink: 0;
        }
        .sidebar-menu > li > a span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .sidebar-menu > li > a:hover {
            background: rgba(99,102,241,0.10) !important;
            color: #a5b4fc !important;
        }
        .sidebar-menu > li > a:hover i { color: #818cf8 !important; }
        .sidebar-menu > li.active > a {
            background: linear-gradient(90deg, rgba(99,102,241,0.20), rgba(99,102,241,0.06)) !important;
            color: #c7d2fe !important;
            border-left: 3px solid #6366f1 !important;
            padding-left: 13px !important;
        }
        .sidebar-menu > li.active > a i { color: #818cf8 !important; }

        /* Divider */
        .sidebar-menu > li.menu-header.border-top {
            border-top: 1px solid #1a1a2e !important;
            margin-top: 6px;
        }

        /* Logout item */
        .sidebar-menu > li.nav-logout > a { color: #f87171 !important; }
        .sidebar-menu > li.nav-logout > a i { color: #f87171 !important; }
        .sidebar-menu > li.nav-logout > a:hover {
            background: rgba(239,68,68,0.08) !important;
            color: #fca5a5 !important;
        }
        .sidebar-menu > li.nav-logout > a:hover i { color: #fca5a5 !important; }

        /* ── SIDEBAR BRAND ── */
        .sidebar-brand {
            background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 100%) !important;
            display: flex !important; align-items: center; gap: 10px;
            padding: 0 18px !important; height: 60px;
            color: #e0e7ff !important; font-size: 0.9rem !important; font-weight: 700 !important;
            text-decoration: none !important; border-bottom: 1px solid rgba(99,102,241,0.2);
        }
        .sidebar-brand .sidebar-brand-icon {
            width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
            background: rgba(129,140,248,0.25); border: 1px solid rgba(129,140,248,0.4);
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-brand .sidebar-brand-icon i { color: #a5b4fc; font-size: 0.85rem; }
        .sidebar-brand .sidebar-brand-name { white-space: nowrap; overflow: hidden; }
        body.sidebar-mini .sidebar-brand { justify-content: center !important; padding: 0 !important; }
        body.sidebar-mini .sidebar-brand .sidebar-brand-name { display: none !important; }

        /* ── MAIN NAVBAR ── */
        .main-navbar { background: #fff !important; box-shadow: 0 1px 6px rgba(0,0,0,0.06) !important; }
        .main-navbar .nav-link-user img { border: 2px solid #818cf8; }

        /* ── MINI SIDEBAR — let Stisla handle width, we handle our extras ── */
        body.sidebar-mini .sidebar-user { padding: 12px 8px !important; }
        body.sidebar-mini .sidebar-user .user-avatar { width: 36px !important; height: 36px !important; margin-bottom: 0 !important; }
        body.sidebar-mini .sidebar-user .user-name,
        body.sidebar-mini .sidebar-user .user-badge { display: none !important; }
        body.sidebar-mini .sidebar-menu > li.menu-header { display: none !important; }
        body.sidebar-mini .sidebar-menu > li > a {
            justify-content: center !important;
            padding: 12px 6px !important;
            margin: 2px 4px !important;
            gap: 0 !important;
        }
        body.sidebar-mini .sidebar-menu > li > a i { width: auto !important; font-size: 1rem !important; }
        body.sidebar-mini .sidebar-menu > li.active > a { border-left: none !important; padding-left: 6px !important; }

        /* ── CONTENT ── */
        .section-header h1 { font-size: 1.3rem !important; font-weight: 700 !important; color: #1e293b; }
    </style>
</head>
<body>
<div id="app">
<div class="main-wrapper main-wrapper-1">

    <!-- Top Navbar -->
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
                            <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>
                        </h6>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="<?= base_url('auth/logout.php') ?>" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <div class="main-sidebar">
        <aside id="sidebar-wrapper">

            <!-- Brand -->
            <a href="<?= base_url('Dashboard/index.php') ?>" class="sidebar-brand">
                <div class="sidebar-brand-icon"><i class="fas fa-heartbeat"></i></div>
                <span class="sidebar-brand-name">Sistem Pakar Gizi</span>
            </a>

            <!-- Profile -->
            <div class="sidebar-user">
                <img class="user-avatar" src="<?= base_url() ?>/asset/assets/img/avatar_0.png" alt="avatar">
                <div class="user-name"><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-badge"><i class="fas fa-shield-alt"></i> Administrator</div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-header">Menu Utama</li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/Dashboard/') ? 'active' : '' ?>">
                    <a href="<?= base_url('Dashboard/index.php') ?>">
                        <i class="fas fa-th-large"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/pasien/') ? 'active' : '' ?>">
                    <a href="<?= base_url('pasien/index.php') ?>">
                        <i class="fas fa-users"></i><span>Data Pasien</span>
                    </a>
                </li>

                <li class="menu-header">Manajemen Data</li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/penyakit/') ? 'active' : '' ?>">
                    <a href="<?= base_url('penyakit/index.php') ?>">
                        <i class="fas fa-virus"></i><span>Data Penyakit</span>
                    </a>
                </li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/gejala/') ? 'active' : '' ?>">
                    <a href="<?= base_url('gejala/index.php') ?>">
                        <i class="fas fa-clipboard-list"></i><span>Data Gejala</span>
                    </a>
                </li>

                <li class="menu-header">Diagnosa</li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/diagnosa/') ? 'active' : '' ?>">
                    <a href="<?= base_url('diagnosa/index.php') ?>">
                        <i class="fas fa-stethoscope"></i><span>Input Diagnosa</span>
                    </a>
                </li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/hasil/') ? 'active' : '' ?>">
                    <a href="<?= base_url('hasil/index.php') ?>">
                        <i class="fas fa-notes-medical"></i><span>Hasil Diagnosa</span>
                    </a>
                </li>

                <li class="menu-header border-top"></li>
                <li class="nav-logout">
                    <a href="<?= base_url('auth/logout.php') ?>">
                        <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
                    </a>
                </li>
            </ul>
        </aside>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <?= $content ?? '' ?>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-left">
            &copy; <?= date('Y') ?> Sistem Pakar Gizi Anak &mdash; Metode Naive Bayes
        </div>
    </footer>

</div><!-- /main-wrapper -->
</div><!-- /app -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.nicescroll@3.7.6/dist/jquery.nicescroll.min.js"></script>
<script src="<?= base_url() ?>/asset/assets/js/stisla.js"></script>
<script src="<?= base_url() ?>/asset/assets/js/scripts.js"></script>
<script src="<?= base_url() ?>/asset/assets/js/custom.js"></script>
<script src="<?= base_url() ?>/asset/datatable/js/datatables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9.15.2/dist/sweetalert2.all.min.js"></script>
<?= $scripts ?? '' ?>
</body>
</html>
