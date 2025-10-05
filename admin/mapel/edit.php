<?php
$currentPage = 'mapel'; $pageTitle = 'Edit Bobot Mapel';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = $_GET['id'];

// Query JOIN untuk mendapatkan nama jurusan
$query = "SELECT mj.*, j.nama_jurusan 
          FROM mapel_jurusan mj
          JOIN jurusan j ON mj.id_jurusan = j.id_jurusan
          WHERE mj.id_mapel_jurusan = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);
if (!$data) { echo "Data tidak ditemukan!"; exit(); }
?>
<div class="card">
    <h2>Form Edit Bobot Mapel</h2>
    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id_mapel_jurusan" value="<?php echo $data['id_mapel_jurusan']; ?>">
        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" value="<?php echo htmlspecialchars($data['nama_jurusan']); ?>" disabled>
        </div>
        <div class="form-group">
            <label for="nama_mapel">Nama Mata Pelajaran</label>
            <input type="text" id="nama_mapel" name="nama_mapel" value="<?php echo htmlspecialchars($data['nama_mapel']); ?>" required>
        </div>
        <div class="form-group">
            <label for="bobot_mapel">Bobot (%)</label>
            <input type="number" id="bobot_mapel" name="bobot_mapel" value="<?php echo htmlspecialchars($data['bobot_mapel']); ?>" min="1" max="100" required>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>
<?php require_once '../../templates/admin_footer.php'; ?>