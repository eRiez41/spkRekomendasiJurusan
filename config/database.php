<?php
// Pengaturan koneksi database
$host = 'localhost'; // atau 127.0.0.1
$user = 'root';      // Default username untuk XAMPP
$pass = 'root';          // Default password untuk XAMPP (kosong)
$db   = 'db_spk_jurusan'; // Nama database yang kita buat

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Mengatur zona waktu
date_default_timezone_set('Asia/Jakarta');
?>