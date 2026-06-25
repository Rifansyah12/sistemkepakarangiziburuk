<?php
require_once '../config/config.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id === 0) { header('Location: indexpasien.php'); exit; }

// Pastikan pasien hanya bisa edit datanya sendiri
if ($id !== (int)$_SESSION['id_pasien']) { header('Location: indexpasien.php'); exit; }

if (isset($_POST['submit'])) {
    $namapasien = mysqli_real_escape_string($con, $_POST['namapasien']);
    $jk         = mysqli_real_escape_string($con, $_POST['jk']);
    $usia       = mysqli_real_escape_string($con, $_POST['usia']);
    $username   = mysqli_real_escape_string($con, $_POST['username']);

    if (!empty($_POST['password'])) {
        $passHash = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $passEsc  = mysqli_real_escape_string($con, $passHash);
        $passSQL  = ", password_user='$passEsc'";
    } else {
        $passSQL = '';
    }

    mysqli_query($con, "UPDATE pasien SET nama_pasien='$namapasien', usernameuser='$username', jk='$jk', usia='$usia' $passSQL WHERE id_pasien = $id") or die(mysqli_error($con));

    echo "<script>
        setTimeout(function(){ swal({ title:'Berhasil', text:'Data berhasil diupdate', type:'success', timer:2000, showConfirmButton:false }); }, 10);
        setTimeout(function(){ window.location.replace('indexpasien.php'); }, 2000);
    </script>";
}

$sql_user = mysqli_query($con, "SELECT * FROM pasien WHERE id_pasien = $id");
$row = mysqli_fetch_assoc($sql_user);

$pageTitle = 'Edit Profil';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Edit Profil</h1>
        <div class="section-header-back">
            <a href="indexpasien.php" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
        </div>
    </div>
    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-md-8 col-12">
                <div class="card">
                    <div class="card-header"><h4>Form Edit Profil</h4></div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <div class="form-group">
                                <label>Nama Pasien</label>
                                <input type="text" class="form-control" name="namapasien" required value="<?= htmlspecialchars($row['nama_pasien'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <select class="form-control" name="jk" required>
                                    <option value="Laki-Laki" <?= $row['jk']==='Laki-Laki' ? 'selected' : '' ?>>Laki-Laki</option>
                                    <option value="Perempuan" <?= $row['jk']==='Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Usia</label>
                                <input type="text" class="form-control" name="usia" required value="<?= htmlspecialchars($row['usia'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" name="username" required value="<?= htmlspecialchars($row['usernameuser'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="form-group">
                                <label>Password Baru <small class="text-muted">(kosongkan jika tidak ingin mengubah)</small></label>
                                <input type="password" class="form-control" name="password" placeholder="Password baru...">
                            </div>
                            <div class="card-footer text-right px-0 pb-0 border-0 bg-transparent">
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan
                                </button>
                                <a href="indexpasien.php" class="btn btn-secondary ml-2">Batal</a>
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
