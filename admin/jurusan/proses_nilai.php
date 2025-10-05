<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login" || !$_POST) {
    header("Location: ../login.php");
    exit();
}

$id_jurusan = $_POST['id_jurusan'];
$nilai_array = $_POST['nilai'];

// Loop melalui setiap nilai yang dikirim dari form
foreach ($nilai_array as $id_kriteria => $nilai) {
    // Sanitasi input
    $id_kriteria = (int)$id_kriteria;
    $nilai = mysqli_real_escape_string($koneksi, $nilai);

    // Query UPSERT: INSERT ... ON DUPLICATE KEY UPDATE ...
    // Ini akan meng-insert baris baru. Jika gagal karena ada UNIQUE key yang sama (id_jurusan, id_kriteria),
    // maka ia akan menjalankan perintah UPDATE.
    $query = "INSERT INTO nilai_matriks (id_jurusan, id_kriteria, nilai) 
              VALUES ($id_jurusan, $id_kriteria, '$nilai')
              ON DUPLICATE KEY UPDATE nilai = '$nilai'";

    // Eksekusi query
    mysqli_query($koneksi, $query);
}

// Redirect kembali ke halaman input nilai dengan pesan sukses
header("Location: nilai.php?id=" . $id_jurusan . "&status=sukses");
exit();
?>