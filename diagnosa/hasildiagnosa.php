<?php
require_once '../config/config.php';

if (!isset($_POST['submit'])) { header('Location: index.php'); exit; }
if (empty($_POST['gejala']) || !is_array($_POST['gejala'])) {
    echo "<script>alert('Pilih minimal 1 gejala!'); window.history.back();</script>"; exit;
}

$id_sesi = session_id();
$id_sesi_escaped = mysqli_real_escape_string($con, $id_sesi);

mysqli_query($con, "DELETE FROM nilai WHERE id_sesi = '$id_sesi_escaped'");
mysqli_query($con, "DELETE FROM nilai_akhir WHERE id_sesi = '$id_sesi_escaped'");

$rowpenyakit = mysqli_num_rows(mysqli_query($con, "SELECT id_penyakit FROM penyakit"));
$p = 1 / max(1, $rowpenyakit);

$rowJumlah = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM gejala"));
$m = $rowJumlah['total'];
$rumus = $m * $p;

$SqlQuery = mysqli_query($con, "SELECT * FROM penyakit");
while ($rowPenyakit = mysqli_fetch_assoc($SqlQuery)) {
    $id = (int)$rowPenyakit['id_penyakit'];
    foreach ($_POST['gejala'] as $value) {
        $Sqlpenyakit1 = mysqli_query($con, "SELECT nama_gejala FROM gejala WHERE id_penyakit = $id");
        $adaGejala = false;
        while ($rg = mysqli_fetch_assoc($Sqlpenyakit1)) {
            if ($value === $rg['nama_gejala']) { $adaGejala = true; break; }
        }
        $rumusgejala1 = round($rumus) + ($adaGejala ? 1 : 0);
        $hasiladagejala = $rumusgejala1 / ($m + 1);
        $sesiEsc = $id_sesi_escaped;
        mysqli_query($con, "INSERT INTO nilai VALUES (NULL, $id, '$hasiladagejala', '$sesiEsc')") or die(mysqli_error($con));
    }
    $Sqlnilai = mysqli_query($con, "SELECT nilai FROM nilai WHERE id_penyakit = $id AND id_sesi = '$id_sesi_escaped'");
    $kali = 1;
    while ($rn = mysqli_fetch_assoc($Sqlnilai)) { $kali *= $rn['nilai']; }
    $hasilakhir = $kali * $p;
    mysqli_query($con, "INSERT INTO nilai_akhir VALUES (NULL, $id, '$hasilakhir', '$id_sesi_escaped')") or die(mysqli_error($con));
}

$namapasienEsc = mysqli_real_escape_string($con, $_POST['namapasien'] ?? '');
$jk = htmlspecialchars($_POST['jk'] ?? '', ENT_QUOTES, 'UTF-8');
$rowPasien = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM pasien WHERE nama_pasien='$namapasienEsc'"));
$rowTop = mysqli_fetch_assoc(mysqli_query($con, "SELECT na.*, p.nama_penyakit, p.solusi FROM nilai_akhir na INNER JOIN penyakit p ON na.id_penyakit=p.id_penyakit WHERE na.id_sesi='$id_sesi_escaped' ORDER BY na.nilai_akhir DESC LIMIT 1"));
$rowMaxNilai = mysqli_fetch_assoc(mysqli_query($con, "SELECT MAX(nilai_akhir) as nilai_akhir FROM nilai_akhir WHERE id_sesi='$id_sesi_escaped'"));
$allNilai = mysqli_query($con, "SELECT na.*, p.nama_penyakit FROM nilai_akhir na INNER JOIN penyakit p ON na.id_penyakit=p.id_penyakit WHERE na.id_sesi='$id_sesi_escaped'");

$pageTitle = 'Hasil Diagnosa';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Hasil Diagnosa</h1>
        <div class="section-header-back">
            <a href="index.php" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <!-- Result card -->
            <div class="col-12">
                <div class="card bg-<?= empty($rowTop['nilai_akhir']) ? 'secondary' : 'danger' ?> text-white text-center py-3">
                    <div class="card-body py-2">
                        <h4 class="mb-1">Kemungkinan Diagnosa</h4>
                        <h2 class="font-weight-bold mb-0">
                            <?= empty($rowTop['nilai_akhir']) ? 'Tidak Terjangkit' : htmlspecialchars($rowTop['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                    </div>
                </div>
            </div>

            <!-- Left: detail form + save -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h4>Detail Hasil</h4></div>
                    <div class="card-body">
                        <form action="../hasil/index.php" method="get">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label font-weight-600">Nama Pasien</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="pasien" value="<?= htmlspecialchars($rowPasien['nama_pasien'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label font-weight-600">Jenis Kelamin</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="jk" value="<?= $jk ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label font-weight-600">Nilai Tertinggi</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($rowMaxNilai['nilai_akhir'] ?? '0', ENT_QUOTES, 'UTF-8') ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label font-weight-600">Jenis Gizi Buruk</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="penyakit" value="<?= empty($rowTop['nilai_akhir']) ? 'Tidak ada Penyakit' : htmlspecialchars($rowTop['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label font-weight-600">Solusi</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" value="<?= empty($rowTop['nilai_akhir']) ? 'Segera Hubungi Dokter' : htmlspecialchars($rowTop['solusi'], ENT_QUOTES, 'UTF-8') ?>" readonly>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-600">Gejala Yang Dialami</label>
                                <div class="d-flex flex-wrap gap-1 mt-1">
                                    <?php foreach ($_POST['gejala'] as $g): ?>
                                        <span class="badge badge-pill badge-primary mr-1 mb-1 px-3 py-2">
                                            <?= htmlspecialchars($g, ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php if (!empty($rowTop['nilai_akhir'])): ?>
                            <div class="text-right mt-3">
                                <button type="submit" name="tambah" class="btn btn-success btn-lg">
                                    <i class="fas fa-save mr-2"></i>Simpan Hasil Diagnosa
                                </button>
                            </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right: image + description -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if (empty($rowTop['nilai_akhir'])): ?>
                            <div class="py-5 text-muted">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h5>Tidak Ditemukan Penyakit</h5>
                                <p>Berdasarkan gejala yang dipilih, tidak ada indikasi gizi buruk.</p>
                            </div>
                        <?php elseif ($rowTop['nama_penyakit'] === 'Kwarshiorkor'): ?>
                            <img src="<?= base_url() ?>/img/slide2.jpg" class="img-fluid rounded mb-3" alt="Kwarshiorkor">
                            <h5 class="text-danger">Kwashiorkor</h5>
                            <p class="text-muted small">Malnutrisi protein. Ditemukan pada anak dengan diet rendah protein dan kalori. Gejala: perut bengkak, pertumbuhan terlambat, sering infeksi.</p>
                        <?php elseif ($rowTop['nama_penyakit'] === 'Marasmik-Kwarshiorkor'): ?>
                            <img src="<?= base_url() ?>/img/slide3.jpg" class="img-fluid rounded mb-3" alt="Marasmik-Kwarshiorkor">
                            <h5 class="text-danger">Marasmik-Kwashiorkor</h5>
                            <p class="text-muted small">Kekurangan energi dan protein. Berat badan di bawah -3 SD, ada edema, kelainan rambut, kulit kering, otot lemah.</p>
                        <?php else: ?>
                            <img src="<?= base_url() ?>/img/slide1.jpg" class="img-fluid rounded mb-3" alt="Marasmus">
                            <h5 class="text-danger">Marasmus</h5>
                            <p class="text-muted small">Kekurangan kalori dan cairan. Cadangan lemak tipis, otot mengecil.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Tabel nilai semua penyakit -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><h4>Tabel Nilai Probabilitas</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead><tr><th>No</th><th>Penyakit</th><th>Nilai Akhir</th></tr></thead>
                                <tbody>
                                    <?php $no=1; while ($rv = mysqli_fetch_assoc($allNilai)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($rv['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($rv['nilai_akhir'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php if (!empty($rowTop['nilai_akhir'])): ?>
                    <div class="card-footer bg-danger text-white text-center">
                        <strong>Diagnosa: <?= htmlspecialchars($rowTop['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?> — Nilai <?= htmlspecialchars($rowTop['nilai_akhir'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$content = ob_get_clean();
include '../layouts/admin.php';
?>
