<?php
require_once '../config/config.php';

if (isset($_POST['submit'])) {
    $namapasien = mysqli_real_escape_string($con, $_POST['namapasien']);
    $idadmin    = (int)$_SESSION['id_admin'];
    $usia       = mysqli_real_escape_string($con, $_POST['usia']);
    $jk         = mysqli_real_escape_string($con, $_POST['jk']);
    $password   = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $username   = mysqli_real_escape_string($con, $_POST['username']);

    $cek = mysqli_num_rows(mysqli_query($con, "SELECT * FROM pasien WHERE usernameuser='$username'"));
    if ($cek > 0) {
        echo "<script>setTimeout(function(){ swal({title:'Gagal',text:'Username sudah digunakan',type:'warning',timer:3000,showConfirmButton:false}); },10);
        setTimeout(function(){ window.location.replace('index.php'); },3000);</script>";
    } else {
        mysqli_query($con, "INSERT INTO pasien VALUES (NULL, '$idadmin', '$namapasien', '$username', '$jk', '$usia tahun', '$password')") or die(mysqli_error($con));
        echo "<script>setTimeout(function(){ swal({title:'Berhasil',text:'Data pasien berhasil disimpan',type:'success',timer:2000,showConfirmButton:false}); },10);
        setTimeout(function(){ window.location.replace('index.php'); },2000);</script>";
    }
}

$pageTitle = 'Data Pasien';
ob_start();
?>

<section class="section">
    <div class="section-header">
        <h1>Data Pasien</h1>
        <div class="section-header-right">
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus mr-1"></i> Tambah Pasien
            </button>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-users mr-2 text-primary"></i>Daftar Pasien</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tblPasien">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Pasien</th>
                                        <th>Username</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Usia</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $q = mysqli_query($con, "SELECT * FROM pasien ORDER BY id_pasien DESC");
                                    while ($row = mysqli_fetch_assoc($q)):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nama_pasien'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($row['usernameuser'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if ($row['jk'] === 'Laki-Laki'): ?>
                                                <span class="badge badge-info"><i class="fas fa-mars mr-1"></i>Laki-Laki</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger"><i class="fas fa-venus mr-1"></i>Perempuan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($row['usia'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= (int)$row['id_pasien'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= (int)$row['id_pasien'] ?>" class="btn btn-sm btn-danger btn-hapus" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus mr-2"></i>Tambah Data Pasien</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Pasien</label>
                        <input type="text" class="form-control" name="namapasien" required placeholder="Masukkan nama pasien">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select class="form-control" name="jk" required>
                            <option value="" disabled selected>Pilih jenis kelamin</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usia (tahun)</label>
                        <input type="number" class="form-control" name="usia" required min="0" max="18" placeholder="Usia dalam tahun">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username" required placeholder="Username untuk login">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="Password untuk login">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
$scripts = '<script>
$(document).ready(function() {
    $(\'#tblPasien\').DataTable({ language: { url: \'\' } });
});
$(\'.btn-hapus\').on(\'click\', function(e) {
    e.preventDefault();
    var href = $(this).attr(\'href\');
    Swal.fire({
        title: \'Hapus Pasien?\',
        text: \'Data yang dihapus tidak dapat dikembalikan.\',
        icon: \'warning\',
        showCancelButton: true,
        confirmButtonColor: \'#e74c3c\',
        cancelButtonColor: \'#6c757d\',
        confirmButtonText: \'Ya, Hapus!\',
        cancelButtonText: \'Batal\'
    }).then(r => { if (r.value) window.location.href = href; });
});
</script>';
include '../layouts/admin.php';
?>
