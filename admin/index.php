<?php
// Mulai session untuk bisa mengakses variabel session
session_start();

// Cek apakah ada session 'status' dan nilainya adalah "login"
if (isset($_SESSION['status']) && $_SESSION['status'] === "login") {
    // Jika sudah login, arahkan ke dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Jika belum login, arahkan ke halaman login
    header("Location: login.php");
    exit();
}
?>