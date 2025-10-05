<?php
$currentPage = 'jurusan';
$pageTitle = 'Input Nilai Kriteria';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { echo "ID Jurusan tidak valid."; exit(); }
$id_jurusan = $_GET['id'];

// Ambil nama jurusan
$jurusan_query = "SELECT nama_jurusan FROM jurusan WHERE id_jurusan = $id_jurusan";
$jurusan_result = mysqli_query($koneksi, $jurusan_query);
$jurusan = mysqli_fetch_assoc($jurusan_result);
if (!$jurusan) { echo "Jurusan tidak ditemukan."; exit(); }

// Ambil semua kriteria
$kriteria_query = "SELECT * FROM kriteria ORDER BY id_kriteria ASC";
$kriteria_result = mysqli_query($koneksi, $kriteria_query);

// Ambil nilai yang sudah ada
$nilai_query = "SELECT id_kriteria, nilai FROM nilai_matriks WHERE id_jurusan = $id_jurusan";
$nilai_result = mysqli_query($koneksi, $nilai_query);
$nilai_existing = [];
while ($row = mysqli_fetch_assoc($nilai_result)) {
    $nilai_existing[$row['id_kriteria']] = $row['nilai'];
}
?>

<style>
.form-group-info {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    background-color: #f8f9fa;
    border: 2px dashed #ccc;
    padding: 10px;
}
.form-group-info label {
    flex: 1;
    font-weight: bold;
    color: #6c757d;
}
.form-group-info span {
    flex: 2;
    font-style: italic;
    color: #6c757d;
}
</style>

<div class="card">
    <h2>Input Nilai untuk: <?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></h2>
    <form action="proses_nilai.php" method="POST">
        <input type="hidden" name="id_jurusan" value="<?php echo $id_jurusan; ?>">

        <?php while ($kriteria = mysqli_fetch_assoc($kriteria_result)): ?>
            
            <?php 
            // ======================================================
            // == LOGIKA BARU ADA DI SINI
            // ======================================================
            // Cek apakah kriteria saat ini adalah C4
            if ($kriteria['kode_kriteria'] === 'C4'): 
            ?>
                <div class="form-group-info">
                    <label>
                        <?php echo htmlspecialchars($kriteria['nama_kriteria']); ?> (<?php echo htmlspecialchars($kriteria['kode_kriteria']); ?>)
                    </label>
                    <span>Nilai ini dihitung otomatis dari nilai rapor siswa (Logika V2).</span>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label for="nilai_<?php echo $kriteria['id_kriteria']; ?>">
                        <?php echo htmlspecialchars($kriteria['nama_kriteria']); ?> (<?php echo htmlspecialchars($kriteria['kode_kriteria']); ?>)
                    </label>
                    <input type="number" step="any" id="nilai_<?php echo $kriteria['id_kriteria']; ?>" 
                           name="nilai[<?php echo $kriteria['id_kriteria']; ?>]"
                           value="<?php echo isset($nilai_existing[$kriteria['id_kriteria']]) ? htmlspecialchars($nilai_existing[$kriteria['id_kriteria']]) : ''; ?>"
                           required>
                </div>
            <?php 
            // Akhir dari pengecekan if/else
            endif; 
            ?>

        <?php endwhile; ?>

        <button type="submit" class="btn">Simpan Perubahan Nilai</button>
        <a href="index.php" class="btn">Kembali ke Daftar Jurusan</a>
    </form>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>