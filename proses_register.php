<?php
session_start();
require 'config.php';
require 'fonnte_helper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $no_wa    = mysqli_real_escape_string($conn, trim($_POST['no_wa']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 1. Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: index.php");
        exit;
    }

    // 2. Simpan data user ke database
    $query = "INSERT INTO users (nama, email, no_wa, password) VALUES ('$nama', '$email', '$no_wa', '$password')";
    
    if (mysqli_query($conn, $query)) {
        // 3. Susun pesan WhatsApp
        $pesan = "Halo *{$nama}*! 👋\n\n"
               . "Terima kasih telah mendaftar di layanan kami.\n"
               . "Berikut detail akun Anda:\n"
               . "• *Nama:* {$nama}\n"
               . "• *Email:* {$email}\n\n"
               . "Silakan login menggunakan email dan password yang telah Anda buat.";

        // 4. Kirim notifikasi ke WhatsApp via Fonnte
        $hasil_wa = kirimPesanWA($no_wa, $pesan);

        if (isset($hasil_wa['status']) && $hasil_wa['status'] == true) {
            $_SESSION['success'] = "Registrasi berhasil! Notifikasi telah dikirim ke WhatsApp Anda.";
        } else {
            $_SESSION['success'] = "Registrasi berhasil, namun notifikasi WA gagal terkirim.";
        }
    } else {
        $_SESSION['error'] = "Terjadi kesalahan sistem: " . mysqli_error($conn);
    }

    header("Location: index.php");
    exit;
}
?>