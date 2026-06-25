<?php
require_once "config/config.php";

// Langkah 1: perbesar kolom password agar cukup untuk bcrypt (60 karakter)
mysqli_query($con, "ALTER TABLE admin MODIFY password VARCHAR(255) NOT NULL");
mysqli_query($con, "ALTER TABLE pasien MODIFY password_user VARCHAR(255) NOT NULL");

// Langkah 2: generate hash yang benar dan update
$hash_admin  = password_hash('admin', PASSWORD_BCRYPT);
$hash_pasien = password_hash('123',   PASSWORD_BCRYPT);

$q1 = mysqli_query($con, "UPDATE admin SET password = '$hash_admin' WHERE username = 'admin'");
$q2 = mysqli_query($con, "UPDATE pasien SET password_user = '$hash_pasien' WHERE usernameuser = 'budi'");

if ($q1 && $q2) {
    echo "<h2 style='color:green;font-family:sans-serif'>✅ Berhasil!</h2>";
    echo "<p style='font-family:sans-serif'>Login dengan:<br><b>Admin:</b> admin / admin<br><b>Pasien:</b> budi / 123</p>";
    echo "<p style='color:red;font-family:sans-serif'><b>⚠️ Hapus file ini setelah login!</b></p>";
    echo "<a href='auth/login.php' style='font-family:sans-serif'>→ Ke halaman login</a>";
} else {
    echo "<h2 style='color:red;font-family:sans-serif'>❌ Gagal: " . mysqli_error($con) . "</h2>";
}
?>
