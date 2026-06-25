<?php
require_once __DIR__ . '/../config/config.php';
if (!isset($_SESSION['id_pasien'])) {
    header('Location: ' . base_url('auth/loginpasien.php'));
    exit;
}
$pageTitle = $pageTitle ?? 'Dashboard Pasien';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Sistem Pakar Gizi Anak</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/assets/css/components.css">
    <link rel="stylesheet" href="<?= base_url() ?>/asset/datatable/css/datatables.css">

    <style>
        /* ── FIX HORIZONTAL SCROLL ── */
        html, body { overflow-x: hidden; max-width: 100%; }
        #app, .main-wrapper { overflow-x: hidden; }
        .main-sidebar, #sidebar-wrapper { overflow-x: hidden; }
        .main-content, .main-footer { overflow-x: hidden; }

        .main-sidebar { background: #0c1a3a !important; box-shadow: 2px 0 16px rgba(0,0,0,0.3) !important; }
        #sidebar-wrapper { background: transparent !important; }

        .sidebar-user {
            padding: 20px 14px 14px;
            background: linear-gradient(135deg, #1d4ed8, #3b82f6);
            text-align: center; transition: all .3s;
        }
        .sidebar-user .user-avatar {
            width: 52px; height: 52px; border-radius: 50%;
            border: 2px solid rgba(191,219,254,0.5);
            margin: 0 auto 10px; display: block; transition: all .3s;
        }
        .sidebar-user .user-name { color: #eff6ff; font-size: 0.84rem; font-weight: 600; margin-bottom: 4px; }
        .sidebar-user .user-badge {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2);
            color: #bfdbfe; font-size: 0.67rem; font-weight: 600;
            padding: 2px 10px; border-radius: 20px;
        }

        .sidebar-menu > li.menu-header {
            padding: 14px 18px 4px !important; font-size: 0.62rem !important;
            font-weight: 700 !important; text-transform: uppercase; letter-spacing: 1.2px; color: #334155 !important;
        }
        .sidebar-menu > li > a {
            display: flex !important; align-items: center; gap: 10px;
            padding: 10px 16px !important; color: #64748b !important;
            font-size: 0.845rem !important; font-weight: 500 !important;
            border-radius: 8px !important; margin: 1px 8px !important;
            transition: all .18s ease !important; text-decoration: none !important;
        }
        .sidebar-menu > li > a i { width: 20px; text-align: center; font-size: 0.9rem; color: #475569; flex-shrink: 0; }
        .sidebar-menu > li > a span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .sidebar-menu > li > a:hover { background: rgba(59,130,246,0.12) !important; color: #93c5fd !important; }
        .sidebar-menu > li > a:hover i { color: #60a5fa !important; }
        .sidebar-menu > li.active > a {
            background: linear-gradient(90deg, rgba(59,130,246,0.22), rgba(59,130,246,0.06)) !important;
            color: #bfdbfe !important; border-left: 3px solid #3b82f6 !important; padding-left: 13px !important;
        }
        .sidebar-menu > li.active > a i { color: #60a5fa !important; }
        .sidebar-menu > li.nav-logout > a { color: #f87171 !important; }
        .sidebar-menu > li.nav-logout > a:hover { background: rgba(239,68,68,0.08) !important; color: #fca5a5 !important; }
        /* ── SIDEBAR BRAND ── */
        .sidebar-brand {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%) !important;
            display: flex !important; align-items: center; gap: 10px;
            padding: 0 18px !important; height: 60px;
            color: #eff6ff !important; font-size: 0.9rem !important; font-weight: 700 !important;
            text-decoration: none !important; border-bottom: 1px solid rgba(99,162,246,0.2);
        }
        .sidebar-brand .sidebar-brand-icon {
            width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-brand .sidebar-brand-icon i { color: #bfdbfe; font-size: 0.85rem; }
        .sidebar-brand .sidebar-brand-name { white-space: nowrap; overflow: hidden; }
        body.sidebar-mini .sidebar-brand { justify-content: center !important; padding: 0 !important; }
        body.sidebar-mini .sidebar-brand .sidebar-brand-name { display: none !important; }

        body.sidebar-mini .sidebar-user { padding: 12px 8px !important; }
        body.sidebar-mini .sidebar-user .user-avatar { width: 36px !important; height: 36px !important; margin-bottom: 0 !important; }
        body.sidebar-mini .sidebar-user .user-name,
        body.sidebar-mini .sidebar-user .user-badge { display: none !important; }
        body.sidebar-mini .sidebar-menu > li.menu-header { display: none !important; }
        body.sidebar-mini .sidebar-menu > li > a {
            justify-content: center !important; padding: 12px 6px !important;
            margin: 2px 4px !important; gap: 0 !important;
        }
        body.sidebar-mini .sidebar-menu > li > a i { width: auto !important; font-size: 1rem !important; }
        body.sidebar-mini .sidebar-menu > li.active > a { border-left: none !important; padding-left: 6px !important; }

        .main-navbar { background: #fff !important; box-shadow: 0 1px 6px rgba(0,0,0,0.06) !important; }
        .section-header h1 { font-size: 1.3rem !important; font-weight: 700 !important; color: #1e293b; }
    </style>
</head>
<body>
<div id="app">
<div class="main-wrapper main-wrapper-1">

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
                        <?= htmlspecialchars($_SESSION['nama_pasien'] ?? 'Pasien', ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0"><?= htmlspecialchars($_SESSION['nama_pasien'] ?? 'Pasien', ENT_QUOTES, 'UTF-8') ?></h6>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="<?= base_url('auth/logoutpasien.php') ?>" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="main-sidebar">
        <aside id="sidebar-wrapper">
            <!-- Brand -->
            <a href="<?= base_url('Dashboard/indexpasien.php') ?>" class="sidebar-brand">
                <div class="sidebar-brand-icon"><i class="fas fa-heartbeat"></i></div>
                <span class="sidebar-brand-name">Sistem Pakar Gizi</span>
            </a>

            <div class="sidebar-user">
                <img class="user-avatar" src="<?= base_url() ?>/asset/assets/img/avatar_0.png" alt="avatar">
                <div class="user-name"><?= htmlspecialchars($_SESSION['nama_pasien'] ?? 'Pasien', ENT_QUOTES, 'UTF-8') ?></div>
                <div class="user-badge"><i class="fas fa-user-injured"></i> Pasien</div>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-header">Menu</li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/Dashboard/') ? 'active' : '' ?>">
                    <a href="<?= base_url('Dashboard/indexpasien.php') ?>">
                        <i class="fas fa-th-large"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="<?= str_contains($_SERVER['REQUEST_URI'], '/diagnosa/') ? 'active' : '' ?>">
                    <a href="<?= base_url('diagnosa/indexpasien.php') ?>">
                        <i class="fas fa-stethoscope"></i><span>Input Diagnosa</span>
                    </a>
                </li>
                <li class="menu-header border-top"></li>
                <li class="nav-logout">
                    <a href="<?= base_url('auth/logoutpasien.php') ?>">
                        <i class="fas fa-sign-out-alt"></i><span>Keluar</span>
                    </a>
                </li>
            </ul>
        </aside>
    </div>

    <div class="main-content">
        <?= $content ?? '' ?>
    </div>

    <footer class="main-footer">
        <div class="footer-left">
            &copy; <?= date('Y') ?> Sistem Pakar Gizi Anak &mdash; Metode Naive Bayes
        </div>
    </footer>

</div>
</div>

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
