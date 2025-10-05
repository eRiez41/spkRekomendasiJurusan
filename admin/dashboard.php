<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
require_once '../templates/admin_header.php';
?>

<div class="card">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h2>
    <p>Ini adalah halaman utama administrasi Sistem Pendukung Keputusan Rekomendasi Jurusan.</p>
    <p>Silakan gunakan menu navigasi di atas untuk mengelola data sistem.</p>
</div>

<?php
require_once '../templates/admin_footer.php';
?>