<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_registrasi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Masukkan Token Device Fonnte Anda di sini
define('FONNTE_TOKEN', 'MASUKKAN_TOKEN_FONNTE_ANDA_DI_SINI');
?>