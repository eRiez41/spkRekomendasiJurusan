<?php
session_start();
require_once '../../config/database.php';

// Cek apakah user sudah login dan apakah ada data POST
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php");
    exit();
}

// --- LOGIKA BARU UNTUK GENERATE KODE OTOMATIS ---

// 1. Cari kode kriteria tertinggi yang ada di database
// Query ini akan mengambil bagian angka dari kode (misal: mengambil '10' dari 'C10'), 
// mengubahnya menjadi angka, dan mencari nilai terbesarnya.
$query_max_kode = "SELECT MAX(CAST(SUBSTRING(kode_kriteria, 2) AS UNSIGNED)) as max_kode FROM kriteria";
$result = mysqli_query($koneksi, $query_max_kode);
$row = mysqli_fetch_assoc($result);
$max_kode_num = $row['max_kode'];

// 2. Tentukan nomor berikutnya
// Jika tabel masih kosong ($max_kode_num adalah NULL), kita mulai dari 1.
// Jika tidak, kita tambahkan 1 ke angka terbesar.
if ($max_kode_num === NULL) {
    $nomor_berikutnya = 1;
} else {
    $nomor_berikutnya = $max_kode_num + 1;
}

// 3. Buat kode kriteria baru dengan format "C" + nomor
$kode_kriteria_baru = 'C' . $nomor_berikutnya;

// --- AKHIR LOGIKA BARU ---


// Ambil data lain dari form (kode kriteria tidak lagi diambil dari form)
$nama_kriteria = mysqli_real_escape_string($koneksi, $_POST['nama_kriteria']);
$tipe = mysqli_real_escape_string($koneksi, $_POST['tipe']);

// Query untuk insert data menggunakan kode kriteria yang baru dibuat
$query_insert = "INSERT INTO kriteria (kode_kriteria, nama_kriteria, tipe) VALUES ('$kode_kriteria_baru', '$nama_kriteria', '$tipe')";

if (mysqli_query($koneksi, $query_insert)) {
    // Jika berhasil, redirect ke halaman utama kriteria
    header("Location: index.php?status=sukses_tambah");
} else {
    // Jika gagal, redirect kembali dengan pesan error
    // (Error bisa terjadi jika ada masalah koneksi atau query)
    header("Location: index.php?status=gagal_tambah");
}

mysqli_close($koneksi);
?>