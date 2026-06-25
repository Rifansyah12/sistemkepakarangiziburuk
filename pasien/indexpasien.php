<?php
require_once '../config/config.php';

$pageTitle = 'Data Profil';
$id_pasien = (int)$_SESSION['id_pasien'];
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Data Profil Saya</h1>
    </div>
    <div class="section-body">
        <div class="row justify-content-center">
            <div class="col-md-8 col-12">
                <div class="card">
                    <div class="card-header"><h4>Informasi Akun</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr><th>#</th><th>Nama Pasien</th><th>Username</th><th>Jenis Kelamin</th><th>Usia</th><th>Aksi</th></tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $q = mysqli_query($con, "SELECT * FROM pasien WHERE id_pasien = $id_pasien");
                                    $no = 1;
                                    if (mysqli_num_rows($q) > 0):
                                        while ($row = mysqli_fetch_assoc($q)):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nama_pasien'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($row['usernameuser'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($row['jk'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($row['usia'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="editpasien.php?id=<?= (int)$row['id_pasien'] ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit mr-1"></i>Edit
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; else: ?>
                                    <tr><td colspan="6" class="text-center text-muted">Data tidak ditemukan</td></tr>
                                    <?php endif; ?>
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
include '../layouts/pasien.php';
?>
