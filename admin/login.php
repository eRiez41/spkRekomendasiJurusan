<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SPK UNPER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>
<body class="login-page">

    <div class="card login-card">
        <h2 style="text-align: center;">ADMIN LOGIN</h2>

        <?php
        // Menampilkan pesan error/sukses dengan class brutalism baru
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'gagal') {
                echo "<div class='brutal-alert alert-error'>Username atau Password salah!</div>";
            }
            if ($_GET['pesan'] == 'logout') {
                echo "<div class='brutal-alert alert-success'>Anda berhasil logout.</div>";
            }
            if ($_GET['pesan'] == 'belum_login') {
                echo "<div class='brutal-alert alert-error'>Anda harus login untuk mengakses halaman admin.</div>";
            }
        }
        ?>

        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">LOGIN</button>
        </form>
    </div>

</body>
</html>