<?php
require_once "../config/config.php";
if (!isset($_SESSION['username'])) {
    header('Location: ' . base_url('auth/login.php'));
    exit;
}
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($con, "DELETE FROM penyakit WHERE id_penyakit = $id");
}
echo "<script>
setTimeout(function(){
    swal({title:'Berhasil',text:'Data berhasil dihapus',type:'success',timer:1200,showConfirmButton:false});
},10);
setTimeout(function(){ window.location.replace('index.php'); },1200);
</script>";
?>
<!DOCTYPE html><html><head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9.15.2/dist/sweetalert2.all.min.js"></script>
</head><body></body></html>
