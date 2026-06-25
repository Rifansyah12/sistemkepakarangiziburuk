<?php
require_once '../config/config.php';

$pageTitle = 'Jenis Gizi Buruk';
ob_start();
?>
<section class="section">
    <div class="section-header">
        <h1>Jenis Gizi Buruk</h1>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0" id="tbl-penyakit">
                        <thead>
                            <tr><th>No</th><th>Nama Penyakit</th><th>Solusi</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($con, "SELECT * FROM penyakit ORDER BY id_penyakit");
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($q)):
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_penyakit'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['solusi'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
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
$scripts = '<script>$(document).ready(function(){ $("#tbl-penyakit").DataTable(); });</script>';
include '../layouts/pasien.php';
?>
