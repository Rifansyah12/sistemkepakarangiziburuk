<?php
require_once '../config/config.php';

if (isset($_GET['tambah'])) {
    $namapasien = mysqli_real_escape_string($con, $_GET['pasien'] ?? '');
    $jk         = mysqli_real_escape_string($con, $_GET['jk'] ?? '');
    $penyakit   = mysqli_real_escape_string($con, $_GET['penyakit'] ?? '');
    $id_sesi    = mysqli_real_escape_string($con, session_id());

    $sql = mysqli_query($con, "SELECT * FROM nilai_akhir INNER JOIN penyakit p ON nilai_akhir.id_penyakit=p.id_penyakit WHERE nilai_akhir.id_sesi='$id_sesi' ORDER BY nilai_akhir DESC LIMIT 1");
    $row = mysqli_fetch_assoc($sql);
    $id  = (int)($row['id_penyakit'] ?? 0);

    mysqli_query($con, "INSERT INTO hasil VALUES (NULL, '$id', '$namapasien', '$jk', '$penyakit')") or die(mysqli_error($con));
    echo "<script>setTimeout(function(){ swal({title:'Berhasil',text:'Hasil diagnosa berhasil disimpan',type:'success',timer:2000,showConfirmButton:false}); },10);
    setTimeout(function(){ window.location.replace('index.php'); },2000);</script>";
}

$pageTitle = 'Hasil Diagnosa';
ob_start();
?>

<section class="section">
    <div class="section-header">
        <h1>Hasil Diagnosa</h1>
        <div class="section-header-right">
            <a href="cetak.php" class="btn btn-success" target="_blank">
                <i class="fas fa-print mr-1"></i> Cetak Laporan
            </a>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-notes-medical mr-2 text-primary"></i>Riwayat Hasil Diagnosa</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tblHasil">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Pasien</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Hasil Diagnosa</th>
                                        <th width="80">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $q = mysqli_query($con, "SELECT * FROM hasil ORDER BY id_hasil DESC");
                                    while ($row = mysqli_fetch_assoc($q)):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['namapasien'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <?php if ($row['jeniskelamin'] === 'Laki-Laki'): ?>
                                                <span class="badge badge-info"><i class="fas fa-mars mr-1"></i>Laki-Laki</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger"><i class="fas fa-venus mr-1"></i>Perempuan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-warning p-2">
                                                <?= htmlspecialchars($row['hasildiagnosa'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="delete.php?id=<?= (int)$row['id_hasil'] ?>" class="btn btn-sm btn-danger btn-hapus" title="Hapus">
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

<?php
$content = ob_get_clean();
$scripts = '<script>
$(document).ready(function() { $(\'#tblHasil\').DataTable({ order: [[0, \'desc\']] }); });
$(\'.btn-hapus\').on(\'click\', function(e) {
    e.preventDefault();
    var href = $(this).attr(\'href\');
    Swal.fire({
        title: \'Hapus Data?\', text: \'Data hasil diagnosa akan dihapus permanen.\',
        icon: \'warning\', showCancelButton: true,
        confirmButtonColor: \'#e74c3c\', cancelButtonColor: \'#6c757d\',
        confirmButtonText: \'Ya, Hapus!\', cancelButtonText: \'Batal\'
    }).then(r => { if (r.value) window.location.href = href; });
});
</script>';
include '../layouts/admin.php';
?>
