<?php
require_once '../config/config.php';

$pageTitle = 'Input Diagnosa';
ob_start();
?>

<section class="section">
    <div class="section-header">
        <h1>Input Diagnosa</h1>
    </div>
    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-stethoscope mr-2 text-primary"></i>Form Diagnosa Gizi Buruk</h4>
                    </div>
                    <div class="card-body">
                        <form action="hasildiagnosa.php" method="post">
                            <div class="form-group">
                                <label><i class="fas fa-user mr-1"></i> Nama Pasien</label>
                                <select class="form-control" name="namapasien" required>
                                    <option value="" disabled selected>Pilih pasien...</option>
                                    <?php
                                    $q = mysqli_query($con, "SELECT * FROM pasien ORDER BY nama_pasien");
                                    while ($r = mysqli_fetch_assoc($q)):
                                    ?>
                                    <option value="<?= htmlspecialchars($r['nama_pasien'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($r['nama_pasien'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-venus-mars mr-1"></i> Jenis Kelamin</label>
                                <select class="form-control" name="jk" required>
                                    <option value="" disabled selected>Pilih jenis kelamin...</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label><i class="fas fa-clipboard-check mr-1"></i> Pilih Gejala yang Dialami</label>
                                <div class="card bg-light border p-3 mt-2" style="max-height:320px; overflow-y:auto;">
                                    <?php
                                    $q = mysqli_query($con, "SELECT g.*, p.nama_penyakit FROM gejala g INNER JOIN penyakit p ON g.id_penyakit=p.id_penyakit ORDER BY p.id_penyakit, g.id_gejala");
                                    $current_penyakit = '';
                                    while ($data = mysqli_fetch_assoc($q)):
                                        if ($data['nama_penyakit'] !== $current_penyakit):
                                            if ($current_penyakit !== '') echo '</div>';
                                            $current_penyakit = $data['nama_penyakit'];
                                            echo '<p class="text-xs font-weight-bold text-uppercase text-muted mt-2 mb-1" style="font-size:0.72rem;letter-spacing:1px;">'
                                                . htmlspecialchars($current_penyakit, ENT_QUOTES, 'UTF-8') . '</p><div>';
                                        endif;
                                        $g = htmlspecialchars($data['nama_gejala'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <div class="custom-control custom-checkbox mb-1">
                                        <input type="checkbox" class="custom-control-input" id="g<?= (int)$data['id_gejala'] ?>" name="gejala[]" value="<?= $g ?>">
                                        <label class="custom-control-label" for="g<?= (int)$data['id_gejala'] ?>"><?= $g ?></label>
                                    </div>
                                    <?php endwhile; echo '</div>'; ?>
                                </div>
                            </div>

                            <div class="card-footer text-right px-0 pb-0 border-0 bg-transparent">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-search mr-2"></i>Proses Diagnosa
                                </button>
                            </div>
                        </form>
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
