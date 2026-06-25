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
                        <form action="hasildiagnosapasien.php" method="post">
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-user mr-1"></i> Nama Pasien</label>
                                <?php
                                $id_pasien = (int)$_SESSION['id_pasien'];
                                $sqlP = mysqli_query($con, "SELECT nama_pasien FROM pasien WHERE id_pasien = $id_pasien");
                                $rowP = mysqli_fetch_assoc($sqlP);
                                $namaPasien = htmlspecialchars($rowP['nama_pasien'] ?? '', ENT_QUOTES, 'UTF-8');
                                ?>
                                <input type="text" class="form-control bg-light" value="<?= $namaPasien ?>" readonly>
                                <input type="hidden" name="namapasien" value="<?= $namaPasien ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-venus-mars mr-1"></i> Jenis Kelamin</label>
                                <select class="form-control" name="jk" required>
                                    <option value="" disabled selected>Pilih jenis kelamin...</option>
                                    <option value="Laki-Laki">Laki-Laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-600"><i class="fas fa-clipboard-check mr-1"></i> Pilih Gejala yang Dialami</label>
                                <div class="card bg-light border p-3 mt-2" style="max-height:320px; overflow-y:auto;">
                                    <?php
                                    $q = mysqli_query($con, "SELECT g.*, p.nama_penyakit FROM gejala g INNER JOIN penyakit p ON g.id_penyakit=p.id_penyakit ORDER BY p.id_penyakit, g.id_gejala");
                                    $cur = ''; $open = false;
                                    while ($data = mysqli_fetch_assoc($q)):
                                        if ($data['nama_penyakit'] !== $cur):
                                            if ($open) echo '</div>';
                                            $cur = $data['nama_penyakit'];
                                            echo '<p class="text-xs font-weight-bold text-uppercase text-muted mt-2 mb-1" style="font-size:0.72rem;letter-spacing:1px;">'
                                                . htmlspecialchars($cur, ENT_QUOTES, 'UTF-8') . '</p><div>';
                                            $open = true;
                                        endif;
                                        $g = htmlspecialchars($data['nama_gejala'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <div class="custom-control custom-checkbox mb-1">
                                        <input type="checkbox" class="custom-control-input" id="gp<?= (int)$data['id_gejala'] ?>" name="gejala[]" value="<?= $g ?>">
                                        <label class="custom-control-label" for="gp<?= (int)$data['id_gejala'] ?>"><?= $g ?></label>
                                    </div>
                                    <?php endwhile; if ($open) echo '</div>'; ?>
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
include '../layouts/pasien.php';
?>
