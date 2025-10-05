<?php
// Memulai session
session_start();

// Menghubungkan ke database
require_once '../config/database.php';

// Mengambil data dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Melakukan query untuk mencari admin
// PENTING: Untuk production, gunakan prepared statements untuk mencegah SQL Injection!
// Ini adalah contoh sederhana.
$query = "SELECT * FROM admin WHERE username='$username'";
$result = mysqli_query($koneksi, $query);
$admin = mysqli_fetch_assoc($result);

// Cek apakah admin ditemukan dan password cocok
// Kita akan menggunakan password_verify jika password di-hash.
// Untuk sekarang kita asumsikan password belum di-hash.
// if ($admin && password_verify($password, $admin['password'])) {
if ($admin && $password == $admin['password']) { // Ubah ini jika password di-hash
    // Login berhasil
    $_SESSION['id_admin'] = $admin['id_admin'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['nama_lengkap'] = $admin['nama_lengkap'];
    $_SESSION['status'] = "login";

    // Arahkan ke dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Login gagal
    header("Location: login.php?pesan=gagal");
    exit();
}
?>