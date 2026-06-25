<?php
require_once '../config/config.php';

if (isset($_POST['submit'])) {
    $namapenyakit = mysqli_real_escape_string($con, $_POST['namapenyakit']);
    $solusi = mysqli_real_escape_string($con, $_POST['solusi']);

    $cek = mysqli_num_rows(mysqli_query($con, "SELECT * FROM penyakit WHERE nama_penyakit='$namapenyakit'"));
    if ($cek > 0) {
        echo "<script>setTimeout(function(){ swal({title:'Gagal',text:'Data penyakit sudah ada',type:'warning',timer:3000,showConfirmButton:false}); },10);
        setTimeout(function(){ window.location.replace('index.php'); },3000);</script>";
    } else {
        mysqli_query($con, "INSERT INTO penyakit VALUES (NULL, '$namapenyakit', '$solusi')") or die(mysqli_error($con));
        echo "<script>setTimeout(function(){ swal({title:'Berhasil',text:'Data penyakit berhasil disimpan',type:'success',timer:2000,showConfirmButton:false}); },10);
        setTimeout(function(){ window.location.replace('index.php'); },2000);</script>";
    }
}

$pageTitle = 'Data Penyakit';
ob_start();
?>

<section class="section">
    <div class="section-header">
        <h1>Data Penyakit</h1>
        <div class="section-header-right">
            <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                <i class="fas fa-plus mr-1"></i> Tambah Penyakit
            </button>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-virus mr-2 text-primary"></i>Daftar Jenis Gizi Buruk</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tblPenyakit">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Penyakit</th>
                                        <th>Solusi / Penanganan</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $q = mysqli_query($con, "SELECT * FROM penyakit ORDER BY id_penyakit ASC");
                                    while ($row = mysqli_fetch_assoc($q)):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <span class="badge badge-danger p-2"><?= htmlspecialchars($row['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($row['solusi'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= (int)$row['id_penyakit'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete.php?id=<?= (int)$row['id_penyakit'] ?>" class="btn btn-sm btn-danger btn-hapus" title="Hapus">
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
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Tambah Data Penyakit</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Penyakit</label>
                        <input type="text" class="form-control" name="namapenyakit" required placeholder="Contoh: Kwashiorkor">
                    </div>
                    <div class="form-group">
                        <label>Solusi / Penanganan</label>
                        <textarea class="form-control" name="solusi" rows="3" required placeholder="Tuliskan solusi penanganan..."></textarea>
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
$(document).ready(function() { $(\'#tblPenyakit\').DataTable(); });
$(\'.btn-hapus\').on(\'click\', function(e) {
    e.preventDefault();
    var href = $(this).attr(\'href\');
    Swal.fire({
        title: \'Hapus Penyakit?\', text: \'Data akan dihapus permanen.\',
        icon: \'warning\', showCancelButton: true,
        confirmButtonColor: \'#e74c3c\', cancelButtonColor: \'#6c757d\',
        confirmButtonText: \'Ya, Hapus!\', cancelButtonText: \'Batal\'
    }).then(r => { if (r.value) window.location.href = href; });
});
</script>';
include '../layouts/admin.php';
?>
