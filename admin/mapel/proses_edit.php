<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php"); exit();
}

$id = $_POST['id_mapel_jurusan'];
$nama_mapel = mysqli_real_escape_string($koneksi, strtolower($_POST['nama_mapel']));
$bobot_mapel = (int)$_POST['bobot_mapel'];

$query = "UPDATE mapel_jurusan SET nama_mapel = '$nama_mapel', bobot_mapel = '$bobot_mapel' WHERE id_mapel_jurusan = $id";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_edit");
} else {
    header("Location: index.php?status=gagal_edit");
}
mysqli_close($koneksi);
?>