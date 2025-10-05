<?php
$currentPage = 'jurusan';
$pageTitle = 'Edit Jurusan';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id_jurusan = $_GET['id'];
$query = "SELECT * FROM jurusan WHERE id_jurusan = $id_jurusan";
$result = mysqli_query($koneksi, $query);
$jurusan = mysqli_fetch_assoc($result);
if (!$jurusan) { echo "Data tidak ditemukan!"; exit(); }
?>

<div class="card">
    <h2>Form Edit Jurusan</h2>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_jurusan" value="<?php echo $jurusan['id_jurusan']; ?>">
        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama_jurusan" value="<?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>" required>
        </div>
        <div class="form-group">
            <label>Fakultas</label>
            <input type="text" name="fakultas" value="<?php echo htmlspecialchars($jurusan['fakultas']); ?>">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?php echo htmlspecialchars($jurusan['deskripsi']); ?></textarea>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>