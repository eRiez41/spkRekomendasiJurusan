<?php
session_start();
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_jurusan = $_GET['id'];
$query = "DELETE FROM jurusan WHERE id_jurusan = $id_jurusan";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?status=sukses_hapus");
} else {
    header("Location: index.php?status=gagal_hapus");
}
mysqli_close($koneksi);
?>