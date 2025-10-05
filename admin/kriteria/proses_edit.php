<?php
session_start();
require_once '../../config/database.php';

// Cek login dan data POST
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php");
    exit();
}

// Ambil data dari form
$id_kriteria = $_POST['id_kriteria'];
$kode_kriteria = mysqli_real_escape_string($koneksi, $_POST['kode_kriteria']);
$nama_kriteria = mysqli_real_escape_string($koneksi, $_POST['nama_kriteria']);
$tipe = mysqli_real_escape_string($koneksi, $_POST['tipe']);

// Query untuk update data
$query = "UPDATE kriteria SET 
            kode_kriteria = '$kode_kriteria', 
            nama_kriteria = '$nama_kriteria', 
            tipe = '$tipe' 
          WHERE id_kriteria = $id_kriteria";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_edit");
} else {
    header("Location: index.php?status=gagal_edit");
}

mysqli_close($koneksi);
?>