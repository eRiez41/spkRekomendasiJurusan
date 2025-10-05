<?php
require_once '../../config/database.php';

// Pastikan ada id_jurusan yang dikirim
if (isset($_GET['id_jurusan']) && is_numeric($_GET['id_jurusan'])) {
    $id_jurusan = $_GET['id_jurusan'];

    // Query untuk menjumlahkan bobot_mapel untuk jurusan yang dipilih
    $query = "SELECT SUM(bobot_mapel) as total FROM mapel_jurusan WHERE id_jurusan = ?";
    
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_jurusan);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    // Kirim hasilnya dalam format JSON
    header('Content-Type: application/json');
    echo json_encode(['total' => (int)$data['total']]);
} else {
    // Jika tidak ada id, kirim 0
    header('Content-Type: application/json');
    echo json_encode(['total' => 0]);
}
?>