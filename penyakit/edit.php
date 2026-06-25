<?php
require_once '../config/config.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

if (isset($_POST['submit'])) {
    $namapenyakit = mysqli_real_escape_string($con, $_POST['namapenyakit']);
    $solusi = mysqli_real_escape_string($con, $_POST['solusi']);
    mysqli_query($con, "UPDATE penyakit SET nama_penyakit='$namapenyakit', solusi='$solusi' WHERE id_penyakit = $id") or die(mysqli_error($con));
    echo "<script>
    setTimeout(function(){ swal({title:'Berhasil',text:'Data berhasil diupdate',type:'success',timer:2000,showConfirmButton:false}); },10);
    setTimeout(function(){ window.location.replace('index.php'); },2000);
    </script>";
}

$SqlQuery = mysqli_query($con, "SELECT * FROM penyakit WHERE id_penyakit = $id");
$row = mysqli_fetch_array($SqlQuery);
if (!$row) { echo "<script>window.location.replace('index.php');</script>"; exit; }

$pageTitle = 'Edit Data Penyakit';
ob_start();
?>

<section class="section">
    <div class="section-header"><h1>Edit Data Penyakit</h1></div>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Update Data Penyakit</h4>
                <div class="card-header-action">
                    <a class="btn btn-warning" href="index.php">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-group">
                        <label>Nama Penyakit</label>
                        <input type="text" class="form-control" name="namapenyakit" required
                            value="<?= htmlspecialchars($row['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label>Solusi</label>
                        <textarea class="form-control" name="solusi" rows="3" required><?= htmlspecialchars($row['solusi'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <div class="card-footer text-right">
                        <button class="btn btn-primary" type="submit" name="submit">Simpan</button>
                        <a class="btn btn-danger" href="index.php">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include '../layouts/admin.php';
?>
