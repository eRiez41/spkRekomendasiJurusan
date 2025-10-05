<?php
session_start();
require_once '../../config/database.php';

// Cek login dan apakah ada ID
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !isset($_GET['id'])) {
    header("Location: ../login.php");
    exit();
}

$id_kriteria = $_GET['id'];

// Query untuk menghapus data
$query = "DELETE FROM kriteria WHERE id_kriteria = $id_kriteria";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_hapus");
} else {
    header("Location: index.php?status=gagal_hapus");
}

mysqli_close($koneksi);
?>