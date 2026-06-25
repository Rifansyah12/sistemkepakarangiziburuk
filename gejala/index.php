<?php
require_once '../config/config.php';

if (isset($_POST['submit'])) {
    $id_penyakit = (int)$_POST['namapenyakit'];
    $gejala = mysqli_real_escape_string($con, $_POST['gejala']);
    $id_admin = (int)$_SESSION['id_admin'];
    mysqli_query($con, "INSERT INTO gejala VALUES (NULL, '$id_admin', '$id_penyakit', '$gejala')") or die(mysqli_error($con));
    echo "<script>setTimeout(function(){ swal({title:'Berhasil',text:'Data gejala berhasil disimpan',type:'success',timer:2000,showConfirmButton:false}); },10);
    setTimeout(function(){ window.location.replace('index.php'); },2000);</script>";
}

$pageTitle = 'Data Gejala';
ob_start();
?>

<section class="section">
    <div class="section-header">
        <h1>Data Gejala</h1>
        <div class="section-header-right">
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus mr-1"></i> Tambah Gejala
            </button>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-clipboard-list mr-2 text-primary"></i>Daftar Gejala Klinis</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tblGejala">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Jenis Penyakit</th>
                                        <th>Nama Gejala</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $q = mysqli_query($con, "SELECT g.*, p.nama_penyakit FROM gejala g INNER JOIN penyakit p ON g.id_penyakit=p.id_penyakit ORDER BY p.id_penyakit, g.id_gejala");
                                    while ($row = mysqli_fetch_assoc($q)):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <span class="badge badge-danger"><?= htmlspecialchars($row['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($row['nama_gejala'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= (int)$row['id_gejala'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= (int)$row['id_gejala'] ?>" class="btn btn-sm btn-danger btn-hapus" title="Hapus">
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
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Tambah Data Gejala</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Jenis Penyakit</label>
                        <select class="form-control" name="namapenyakit" required>
                            <option value="" disabled selected>Pilih jenis penyakit</option>
                            <?php
                            $q2 = mysqli_query($con, "SELECT * FROM penyakit ORDER BY id_penyakit");
                            while ($r2 = mysqli_fetch_assoc($q2)):
                            ?>
                            <option value="<?= (int)$r2['id_penyakit'] ?>"><?= htmlspecialchars($r2['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Gejala</label>
                        <input type="text" class="form-control" name="gejala" required placeholder="Masukkan nama gejala klinis">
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
$(document).ready(function() { $(\'#tblGejala\').DataTable(); });
$(\'.btn-hapus\').on(\'click\', function(e) {
    e.preventDefault();
    var href = $(this).attr(\'href\');
    Swal.fire({
        title: \'Hapus Gejala?\', text: \'Data akan dihapus permanen.\',
        icon: \'warning\', showCancelButton: true,
        confirmButtonColor: \'#e74c3c\', cancelButtonColor: \'#6c757d\',
        confirmButtonText: \'Ya, Hapus!\', cancelButtonText: \'Batal\'
    }).then(r => { if (r.value) window.location.href = href; });
});
</script>';
include '../layouts/admin.php';
?>
