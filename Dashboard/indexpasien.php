<?php
require_once '../config/config.php';

$pageTitle = 'Dashboard Pasien';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['nama_pasien'] ?? 'Pasien', ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary"><i class="fas fa-heartbeat"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Gizi Buruk</h4></div>
                        <div class="card-body">
                            <p class="mb-0 text-muted small">Kondisi kekurangan zat gizi yang menyebabkan berat dan tinggi badan tidak sesuai usia, harus ditetapkan oleh tenaga medis.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success"><i class="fas fa-brain"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Naive Bayes</h4></div>
                        <div class="card-body">
                            <p class="mb-0 text-muted small">Metode klasifikasi berbasis probabilitas dan statistik oleh Thomas Bayes, digunakan untuk menentukan kemungkinan penyakit berdasarkan gejala.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning"><i class="fas fa-clipboard-list"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Gejala</h4></div>
                        <div class="card-body">
                            <p class="mb-0 text-muted small">Pilih gejala yang dialami anak Anda untuk mengetahui kemungkinan diagnosa gizi buruk yang relevan.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger"><i class="fas fa-info-circle"></i></div>
                    <div class="card-wrap">
                        <div class="card-header"><h4>Tentang</h4></div>
                        <div class="card-body">
                            <p class="mb-0 text-muted small">Aplikasi ini membantu mendiagnosa gizi buruk pada balita berdasarkan gejala yang dialami menggunakan metode Naive Bayes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-4">
                        <h5 class="text-muted mb-3">Siap melakukan diagnosa?</h5>
                        <a href="<?= base_url('diagnosa/indexpasien.php') ?>" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-stethoscope mr-2"></i>Input Diagnosa Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$content = ob_get_clean();
include '../layouts/pasien.php';
?>
