<?php
require_once '../config/config.php';

if (isset($_POST['submit'])) {
    $id_penyakit = (int)$_POST['namapenyakit'];
    $gejala = mysqli_real_escape_string($con, $_POST['gejala']);
    $id_admin = (int)$_SESSION['id_admin'];
    mysqli_query($con, "INSERT INTO gejala VALUES (NULL, '$id_admin', '$id_penyakit', '$gejala')") or die(mysqli_error($con));
    header('Location: index.php'); exit;
}

$pageTitle = 'Tambah Gejala';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Tambah Gejala</h1>
        <div class="section-header-back">
            <a href="index.php" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-md-8 col-12">
                <div class="card">
                    <div class="card-header"><h4>Form Tambah Gejala</h4></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Jenis Penyakit</label>
                                <select class="form-control" name="namapenyakit" required>
                                    <option value="" disabled selected>Pilih penyakit...</option>
                                    <?php
                                    $q = mysqli_query($con, "SELECT * FROM penyakit");
                                    while ($r = mysqli_fetch_assoc($q)):
                                    ?>
                                    <option value="<?= (int)$r['id_penyakit'] ?>"><?= htmlspecialchars($r['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Nama Gejala</label>
                                <input type="text" class="form-control" name="gejala" required placeholder="Masukkan nama gejala">
                            </div>
                            <div class="card-footer text-right px-0 pb-0 border-0 bg-transparent">
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan
                                </button>
                                <a href="index.php" class="btn btn-secondary ml-2">Batal</a>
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
