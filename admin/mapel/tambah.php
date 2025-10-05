<?php
$currentPage = 'mapel';
$pageTitle = 'Tambah Bobot Mapel';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

// Ambil daftar jurusan untuk dropdown
$jurusan_query = "SELECT id_jurusan, nama_jurusan FROM jurusan ORDER BY nama_jurusan ASC";
$jurusan_result = mysqli_query($koneksi, $jurusan_query);

// Definisikan daftar mapel yang valid (sesuai form V2)
$daftar_mapel = ['matematika', 'bahasa_inggris', 'fisika', 'ekonomi'];
?>

<div class="card">
    <h2>Form Tambah Bobot Mapel</h2>
    <form action="proses_tambah.php" method="POST">
        <div class="form-group">
            <label for="id_jurusan">Pilih Jurusan</label>
            <select id="id_jurusan" name="id_jurusan" required>
                <option value="">-- Pilih Jurusan --</option>
                <?php while ($jurusan = mysqli_fetch_assoc($jurusan_result)): ?>
                    <option value="<?php echo $jurusan['id_jurusan']; ?>"><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="nama_mapel">Pilih Mata Pelajaran</label>
            <select id="nama_mapel" name="nama_mapel" required>
                <option value="">-- Pilih Mapel --</option>
                <?php foreach($daftar_mapel as $mapel): ?>
                    <option value="<?php echo $mapel; ?>"><?php echo ucfirst(str_replace('_', ' ', $mapel)); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="bobot_mapel">Bobot (%)</label>
            <input type="number" id="bobot_mapel" name="bobot_mapel" min="1" max="100" required>
            <small id="sisa_bobot_info" style="color:var(--primary-color); font-weight:bold;"></small>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Kembali</a>
    </form>
</div>

<script>
    document.getElementById('id_jurusan').addEventListener('change', function() {
        const idJurusan = this.value;
        const infoElement = document.getElementById('sisa_bobot_info');
        
        if (!idJurusan) {
            infoElement.textContent = '';
            return;
        }

        // Ambil data total bobot dari API kita
        fetch('get_total_bobot.php?id_jurusan=' + idJurusan)
            .then(response => response.json())
            .then(data => {
                const totalBobot = data.total;
                const sisaBobot = 100 - totalBobot;
                
                if (sisaBobot <= 0) {
                    infoElement.textContent = 'Total bobot untuk jurusan ini sudah 100%. Anda perlu mengedit bobot yang ada.';
                    infoElement.style.color = 'red';
                } else {
                    infoElement.textContent = 'Sisa bobot yang bisa dialokasikan: ' + sisaBobot + '%';
                    infoElement.style.color = 'var(--primary-color)';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                infoElement.textContent = 'Gagal memuat total bobot.';
            });
    });
</script>

<?php require_once '../../templates/admin_footer.php'; ?>