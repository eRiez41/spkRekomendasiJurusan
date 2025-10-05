<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php"); exit();
}

$id_jurusan = $_POST['id_jurusan'];
$nama_mapel = mysqli_real_escape_string($koneksi, strtolower($_POST['nama_mapel']));
$bobot_mapel = (int)$_POST['bobot_mapel'];

$query = "INSERT INTO mapel_jurusan (id_jurusan, nama_mapel, bobot_mapel) VALUES ('$id_jurusan', '$nama_mapel', '$bobot_mapel')";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_tambah");
} else {
    header("Location: index.php?status=gagal_tambah&error=" . mysqli_error($koneksi));
}
mysqli_close($koneksi);
?>