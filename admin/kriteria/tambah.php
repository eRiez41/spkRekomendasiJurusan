<?php
$currentPage = 'kriteria';
$pageTitle = 'Tambah Kriteria';
require_once '../../templates/admin_header.php';
?>

<div class="card">
    <h2>Form Tambah Kriteria</h2>
    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria</label>
            <input type="text" id="nama_kriteria" name="nama_kriteria" required>
        </div>
        <div class="form-group">
            <label for="tipe">Tipe Kriteria</label>
            <select id="tipe" name="tipe" required>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>