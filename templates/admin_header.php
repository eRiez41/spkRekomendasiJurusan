<?php
// Selalu mulai session di awal
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login.
if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
    header("Location: http://" . $_SERVER['HTTP_HOST'] . "/spk-jurusan/admin/login.php?pesan=belum_login");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Admin SPK' : 'Admin Panel'; ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/assets/css/admin-style.css">
</head>
<body>
    <header>
        <h1>ADMIN SPK</h1>
        <nav>
            <ul>
                <li><a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/admin/dashboard.php" 
                   class="<?php echo ($currentPage === 'dashboard') ? 'nav-active' : ''; ?>">Dashboard</a></li>
                
                <li><a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/admin/kriteria/index.php" 
                   class="<?php echo ($currentPage === 'kriteria') ? 'nav-active' : ''; ?>">Kriteria</a></li>
                
                <li><a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/admin/jurusan/index.php" 
                   class="<?php echo ($currentPage === 'jurusan') ? 'nav-active' : ''; ?>">Jurusan</a></li>
                
                <li><a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/admin/mapel/index.php" 
                   class="<?php echo ($currentPage === 'mapel') ? 'nav-active' : ''; ?>">Bobot Mapel (V2)</a></li>
                
                <li><a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/spk-jurusan/admin/logout.php" class="logout-btn">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>