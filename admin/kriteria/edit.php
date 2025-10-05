<?php
$currentPage = 'kriteria';
$pageTitle = 'Edit Kriteria';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id_kriteria = $_GET['id'];
$query = "SELECT * FROM kriteria WHERE id_kriteria = $id_kriteria";
$result = mysqli_query($koneksi, $query);
$kriteria = mysqli_fetch_assoc($result);
if (!$kriteria) {
    echo "Data tidak ditemukan!";
    exit();
}
?>

<div class="card">
    <h2>Form Edit Kriteria</h2>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_kriteria" value="<?php echo $kriteria['id_kriteria']; ?>">
        <div class="form-group">
            <label for="kode_kriteria">Kode Kriteria</label>
            <input type="text" id="kode_kriteria" name="kode_kriteria" value="<?php echo htmlspecialchars($kriteria['kode_kriteria']); ?>" required>
        </div>
        <div class="form-group">
            <label for="nama_kriteria">Nama Kriteria</label>
            <input type="text" id="nama_kriteria" name="nama_kriteria" value="<?php echo htmlspecialchars($kriteria['nama_kriteria']); ?>" required>
        </div>
        <div class="form-group">
            <label for="tipe">Tipe Kriteria</label>
            <select id="tipe" name="tipe" required>
                <option value="benefit" <?php if($kriteria['tipe'] == 'benefit') echo 'selected'; ?>>Benefit</option>
                <option value="cost" <?php if($kriteria['tipe'] == 'cost') echo 'selected'; ?>>Cost</option>
            </select>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>