<?php
require_once '../config/config.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

if (isset($_POST['submit'])) {
    $id_penyakit = (int)$_POST['namapenyakit'];
    $gejala = mysqli_real_escape_string($con, $_POST['gejala']);
    $id_admin = (int)$_SESSION['id_admin'];
    mysqli_query($con, "UPDATE gejala SET id_admin=$id_admin, id_penyakit=$id_penyakit, nama_gejala='$gejala' WHERE id_gejala = $id") or die(mysqli_error($con));
    echo "<script>
    setTimeout(function(){ swal({title:'Berhasil',text:'Data berhasil diupdate',type:'success',timer:2000,showConfirmButton:false}); },10);
    setTimeout(function(){ window.location.replace('index.php'); },2000);
    </script>";
}

$SqlQuery = mysqli_query($con, "SELECT gejala.*, p.nama_penyakit FROM gejala INNER JOIN penyakit AS p ON gejala.id_penyakit=p.id_penyakit WHERE gejala.id_gejala=$id");
$row = mysqli_fetch_array($SqlQuery);
if (!$row) { echo "<script>window.location.replace('index.php');</script>"; exit; }

$pageTitle = 'Edit Data Gejala';
ob_start();
?>

<section class="section">
    <div class="section-header"><h1>Edit Data Gejala</h1></div>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Update Data Gejala</h4>
                <div class="card-header-action">
                    <a class="btn btn-warning" href="index.php">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-group">
                        <label>Pilih Penyakit</label>
                        <select class="custom-select" name="namapenyakit" required>
                            <?php
                            $sql2 = mysqli_query($con, "SELECT * FROM penyakit");
                            while ($row2 = mysqli_fetch_array($sql2)) {
                                $sel = ($row2['id_penyakit'] == $row['id_penyakit']) ? 'selected' : '';
                                echo "<option value=\"{$row2['id_penyakit']}\" $sel>"
                                    . htmlspecialchars($row2['nama_penyakit'], ENT_QUOTES, 'UTF-8')
                                    . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Gejala</label>
                        <input type="text" class="form-control" name="gejala" required
                            value="<?= htmlspecialchars($row['nama_gejala'], ENT_QUOTES, 'UTF-8') ?>">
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
