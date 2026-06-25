<?php
require_once '../config/config.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id === 0) { header('Location: index.php'); exit; }

if (isset($_POST['submit'])) {
    $namapasien = mysqli_real_escape_string($con, $_POST['namapasien']);
    $usia       = mysqli_real_escape_string($con, $_POST['usia']);
    $jk         = mysqli_real_escape_string($con, $_POST['jk']);
    $username   = mysqli_real_escape_string($con, $_POST['username']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $passEsc  = mysqli_real_escape_string($con, $password);
        $passSQL  = ", password_user='$passEsc'";
    } else {
        $passSQL = '';
    }

    mysqli_query($con, "UPDATE pasien SET nama_pasien='$namapasien', usernameuser='$username', jk='$jk', usia='$usia tahun'$passSQL WHERE id_pasien = $id") or die(mysqli_error($con));

    echo "<script>
    setTimeout(function(){ swal({title:'Berhasil',text:'Data berhasil diupdate',type:'success',timer:2000,showConfirmButton:false}); },10);
    setTimeout(function(){ window.location.replace('index.php'); },2000);
    </script>";
}

$sql_user = mysqli_query($con, "SELECT * FROM pasien WHERE id_pasien = $id") or die(mysqli_error($con));
$row = mysqli_fetch_array($sql_user);
if (!$row) { echo "<script>window.location.replace('index.php');</script>"; exit; }

$pageTitle = 'Edit Data Pasien';
ob_start();
?>

<section class="section">
    <div class="section-header"><h1>Edit Data Pasien</h1></div>
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Update Data Pasien</h4>
                <div class="card-header-action">
                    <a class="btn btn-warning" href="index.php">Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="form-group">
                        <label>Nama Pasien</label>
                        <input type="text" class="form-control" name="namapasien" required
                            value="<?= htmlspecialchars($row['nama_pasien'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select class="custom-select" name="jk" required>
                            <option value="Laki-Laki" <?= $row['jk'] === 'Laki-Laki' ? 'selected' : '' ?>>Laki-Laki</option>
                            <option value="Perempuan" <?= $row['jk'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usia</label>
                        <input type="text" class="form-control" name="usia" required
                            value="<?= htmlspecialchars(str_replace(' tahun', '', $row['usia']), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" required
                            value="<?= htmlspecialchars($row['usernameuser'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group">
                        <label>Password Baru <small class="text-muted">(kosongkan jika tidak ingin diubah)</small></label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan password baru...">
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
