<?php
require_once '../config/config.php';

$pageTitle = 'Daftar Gejala';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Daftar Gejala</h1>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0" id="tbl-gejala">
                        <thead>
                            <tr><th>No</th><th>Jenis Penyakit</th><th>Nama Gejala</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($con, "SELECT g.nama_gejala, p.nama_penyakit FROM gejala g INNER JOIN penyakit p ON g.id_penyakit=p.id_penyakit ORDER BY p.id_penyakit, g.id_gejala");
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['nama_gejala'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$content = ob_get_clean();
$scripts = '<script>$(document).ready(function(){ $("#tbl-gejala").DataTable(); });</script>';
include '../layouts/pasien.php';
?>
