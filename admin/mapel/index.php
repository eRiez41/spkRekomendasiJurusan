<?php
$currentPage = 'mapel';
$pageTitle = 'Manajemen Bobot Mata Pelajaran';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

$query = "SELECT mj.*, j.nama_jurusan 
          FROM mapel_jurusan mj
          JOIN jurusan j ON mj.id_jurusan = j.id_jurusan
          ORDER BY j.nama_jurusan, mj.nama_mapel ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="card">
    <h2>Daftar Bobot Mata Pelajaran (untuk V2)</h2>
    <a href="tambah.php" class="btn btn-tambah">Tambah Bobot Mapel</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Bobot (%)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php 
                    // Variabel untuk melacak nama jurusan terakhir yang ditampilkan
                    $jurusan_sekarang = null; 
                    ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php 
                                // Tampilkan nama jurusan HANYA jika berbeda dari baris sebelumnya
                                if ($row['nama_jurusan'] !== $jurusan_sekarang) {
                                    echo htmlspecialchars($row['nama_jurusan']);
                                    $jurusan_sekarang = $row['nama_jurusan'];
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['nama_mapel']); ?></td>
                            <td><?php echo htmlspecialchars($row['bobot_mapel']); ?>%</td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id_mapel_jurusan']; ?>" class="btn">Edit</a>
                                <a href="hapus.php?id=<?php echo $row['id_mapel_jurusan']; ?>" class="btn" onclick="return confirm('Yakin?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">Belum ada data bobot mata pelajaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../templates/admin_footer.php'; ?>