<?php
// date_default_timezone_set('Asia/Jakarta');
// session_start();
// $con = mysqli_connect('mysql', 'root', '', 'sistempakargiziburuk');
// if (mysqli_connect_errno()) {
//     echo mysqli_connect_error();
// }


// function base_url($url = null)
// {
//     $base_url = "http://localhost:8080/sistempakargizianak_metode_navie_bayes-master";
//     if ($url != null) {
//         return $base_url . "/" . $url;
//     } else {
//         return $base_url;
//     }
// }

date_default_timezone_set('Asia/Jakarta');
session_start();

// ── DATABASE CONFIG ──
// Ganti nilai di bawah sesuai database yang dibuat di cPanel
define('DB_HOST', 'localhost');
define('DB_USER', 'jannahdi_sistem_pakar');       // ganti sesuai username DB di cPanel
define('DB_PASS', 'sistempakar1!');         // ganti sesuai password DB di cPanel
define('DB_NAME', 'jannahdi_sistem_pakar');        // ganti sesuai nama DB di cPanel

$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (mysqli_connect_errno()) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

function base_url($url = null)
{
    $base_url = "https://sistempakat.jannahdigitalteknologi.site";
    if ($url != null) {
        return $base_url . "/" . $url;
    } else {
        return $base_url;
    }
}
