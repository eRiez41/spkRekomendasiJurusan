<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !isset($_GET['id'])) {
    header("Location: ../login.php"); exit();
}

$id = $_GET['id'];
$query = "DELETE FROM mapel_jurusan WHERE id_mapel_jurusan = $id";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_hapus");
} else {
    header("Location: index.php?status=gagal_hapus");
}
mysqli_close($koneksi);
?>