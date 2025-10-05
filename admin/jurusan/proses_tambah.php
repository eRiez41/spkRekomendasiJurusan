<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php");
    exit();
}

$nama_jurusan = mysqli_real_escape_string($koneksi, $_POST['nama_jurusan']);
$fakultas = mysqli_real_escape_string($koneksi, $_POST['fakultas']);
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

$query = "INSERT INTO jurusan (nama_jurusan, fakultas, deskripsi) VALUES ('$nama_jurusan', '$fakultas', '$deskripsi')";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_tambah");
} else {
    header("Location: index.php?status=gagal_tambah");
}

mysqli_close($koneksi);
?>