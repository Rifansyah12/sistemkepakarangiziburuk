<?php
require_once '../config/config.php';

$tot_pasien   = mysqli_num_rows(mysqli_query($con, "SELECT id_pasien FROM pasien"));
$tot_penyakit = mysqli_num_rows(mysqli_query($con, "SELECT id_penyakit FROM penyakit"));
$tot_gejala   = mysqli_num_rows(mysqli_query($con, "SELECT id_gejala FROM gejala"));
$tot_diagnosa = mysqli_num_rows(mysqli_query($con, "SELECT id_hasil FROM hasil"));

$pageTitle = 'Dashboard';
ob_start();
?>

<style>
    .stat-card {
        border: none; border-radius: 14px;
        padding: 22px 24px;
        display: flex; align-items: center; gap: 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        transition: transform .2s, box-shadow .2s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.12); }

    .stat-icon {
        width: 54px; height: 54px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .stat-icon i { font-size: 1.4rem; }

    .stat-info .stat-num {
        font-size: 1.9rem; font-weight: 700; line-height: 1;
        color: #0f172a; margin-bottom: 4px;
    }
    .stat-info .stat-lbl { font-size: 0.8rem; color: #64748b; font-weight: 500; }

    .card-indigo  { background: #eef2ff; }
    .card-violet  { background: #f5f3ff; }
    .card-sky     { background: #f0f9ff; }
    .card-emerald { background: #ecfdf5; }

    .icon-indigo  { background: #6366f1; color: white; }
    .icon-violet  { background: #7c3aed; color: white; }
    .icon-sky     { background: #0ea5e9; color: white; }
    .icon-emerald { background: #10b981; color: white; }

    .info-card {
        border: none; border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .info-card .info-card-header {
        padding: 16px 22px;
        display: flex; align-items: center; gap: 10px;
        border-bottom: 1px solid #f1f5f9;
    }
    .info-card .info-card-header .ic-icon {
        width: 34px; height: 34px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
    }
    .info-card .info-card-header h5 {
        font-size: 0.9rem; font-weight: 700; color: #1e293b; margin: 0;
    }
    .info-card .info-card-body { padding: 18px 22px; }
    .info-card p { font-size: 0.875rem; color: #475569; line-height: 1.75; margin: 0; }

    .page-title {
        font-size: 1.3rem; font-weight: 700; color: #0f172a; margin-bottom: 4px;
    }
    .page-sub { font-size: 0.875rem; color: #64748b; }
</style>

<section class="section">
    <div class="section-body">

        <!-- Page Header -->
        <div class="mb-4">
            <div class="page-title">Dashboard Admin</div>
            <div class="page-sub">
                Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                &mdash; <?= date('l, d F Y') ?>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card card-indigo">
                    <div class="stat-icon icon-indigo"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <div class="stat-num"><?= $tot_pasien ?></div>
                        <div class="stat-lbl">Total Pasien</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card card-violet">
                    <div class="stat-icon icon-violet"><i class="fas fa-virus"></i></div>
                    <div class="stat-info">
                        <div class="stat-num"><?= $tot_penyakit ?></div>
                        <div class="stat-lbl">Jenis Penyakit</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card card-sky">
                    <div class="stat-icon icon-sky"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-info">
                        <div class="stat-num"><?= $tot_gejala ?></div>
                        <div class="stat-lbl">Total Gejala</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card card-emerald">
                    <div class="stat-icon icon-emerald"><i class="fas fa-notes-medical"></i></div>
                    <div class="stat-info">
                        <div class="stat-num"><?= $tot_diagnosa ?></div>
                        <div class="stat-lbl">Hasil Diagnosa</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="row">
            <div class="col-lg-6 mb-3">
                <div class="card info-card">
                    <div class="info-card-header">
                        <div class="ic-icon" style="background:#eef2ff">
                            <i class="fas fa-child" style="color:#6366f1;font-size:.9rem"></i>
                        </div>
                        <h5>Apa itu Gizi Buruk?</h5>
                    </div>
                    <div class="info-card-body">
                        <p>Gizi buruk adalah kondisi kekurangan zat gizi yang ditandai dengan berat dan tinggi badan di bawah rata-rata sesuai usia. Kondisi ini harus ditetapkan oleh tenaga medis dan memerlukan penanganan segera.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div class="card info-card">
                    <div class="info-card-header">
                        <div class="ic-icon" style="background:#f5f3ff">
                            <i class="fas fa-brain" style="color:#7c3aed;font-size:.9rem"></i>
                        </div>
                        <h5>Metode Naive Bayes</h5>
                    </div>
                    <div class="info-card-body">
                        <p>Naive Bayes adalah algoritma klasifikasi berbasis probabilitas yang dikemukakan Thomas Bayes. Sistem ini menggunakan metode m-estimate untuk menghitung kemungkinan jenis gizi buruk berdasarkan gejala yang dipilih.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div class="card info-card">
                    <div class="info-card-header">
                        <div class="ic-icon" style="background:#f0f9ff">
                            <i class="fas fa-list-ul" style="color:#0ea5e9;font-size:.9rem"></i>
                        </div>
                        <h5>Gejala Klinis</h5>
                    </div>
                    <div class="info-card-body">
                        <p>Sistem mencakup <?= $tot_gejala ?> gejala klinis yang tersebar pada <?= $tot_penyakit ?> jenis gizi buruk: Kwashiorkor, Marasmus, dan Marasmik-Kwashiorkor. Pasien memilih gejala yang dialami untuk mendapatkan diagnosa.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div class="card info-card">
                    <div class="info-card-header">
                        <div class="ic-icon" style="background:#ecfdf5">
                            <i class="fas fa-info-circle" style="color:#10b981;font-size:.9rem"></i>
                        </div>
                        <h5>Tentang Aplikasi</h5>
                    </div>
                    <div class="info-card-body">
                        <p>Aplikasi ini dirancang untuk membantu tenaga medis dan orang tua dalam mendeteksi dini gizi buruk pada anak. Total <?= $tot_diagnosa ?> diagnosa telah dilakukan untuk <?= $tot_pasien ?> pasien terdaftar.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php
$content = ob_get_clean();
include '../layouts/admin.php';
?>
