<?php
$currentPage = 'jurusan';
$pageTitle = 'Tambah Jurusan';
require_once '../../templates/admin_header.php';
?>

<div class="card">
    <h2>Form Tambah Jurusan</h2>
    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label for="nama_jurusan">Nama Jurusan</label>
            <input type="text" id="nama_jurusan" name="nama_jurusan" required>
        </div>
        <div class="form-group">
            <label for="fakultas">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas">
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"></textarea>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>