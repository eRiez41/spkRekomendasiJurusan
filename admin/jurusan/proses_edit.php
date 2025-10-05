<?php
session_start();
require_once '../../config/database.php';

if (!isset($_POST['id_jurusan'])) {
    header("Location: index.php");
    exit();
}

$id_jurusan = $_POST['id_jurusan'];
$nama_jurusan = mysqli_real_escape_string($koneksi, $_POST['nama_jurusan']);
$fakultas = mysqli_real_escape_string($koneksi, $_POST['fakultas']);
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

$query = "UPDATE jurusan SET 
            nama_jurusan = '$nama_jurusan', 
            fakultas = '$fakultas', 
            deskripsi = '$deskripsi' 
          WHERE id_jurusan = $id_jurusan";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_edit");
} else {
    header("Location: index.php?status=gagal_edit");
}
mysqli_close($koneksi);
?>