<?php
$currentPage = 'jurusan';
$pageTitle = 'Manajemen Jurusan';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

// Ambil semua kriteria untuk header tabel
$kriteria_query = "SELECT id_kriteria, kode_kriteria FROM kriteria ORDER BY id_kriteria ASC";
$kriteria_result = mysqli_query($koneksi, $kriteria_query);
$kriteria_list = [];
while ($row = mysqli_fetch_assoc($kriteria_result)) {
    $kriteria_list[] = $row;
}

// Ambil semua data nilai dan susun dalam format yang mudah diakses
$nilai_query = "SELECT id_jurusan, id_kriteria, nilai FROM nilai_matriks";
$nilai_result = mysqli_query($koneksi, $nilai_query);
$nilai_matriks = [];
while ($row = mysqli_fetch_assoc($nilai_result)) {
    $nilai_matriks[$row['id_jurusan']][$row['id_kriteria']] = $row['nilai'];
}

// Ambil semua jurusan
$jurusan_query = "SELECT * FROM jurusan ORDER BY id_jurusan ASC";
$jurusan_result = mysqli_query($koneksi, $jurusan_query);
?>

<div class="card">
    <h2>Daftar Jurusan & Nilai Kriteria</h2>
    <a href="tambah.php" class="btn btn-tambah">Tambah Jurusan Baru</a>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th rowspan="2">No.</th>
                    <th rowspan="2">Nama Jurusan</th>
                    <th colspan="<?php echo count($kriteria_list); ?>">Nilai Kriteria</th>
                    <th rowspan="2">Aksi</th>
                </tr>
                <tr>
                    <?php
                    foreach ($kriteria_list as $kriteria) {
                        echo "<th>" . htmlspecialchars($kriteria['kode_kriteria']) . "</th>";
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($jurusan_result) > 0) {
                    $no = 1;
                    while ($jurusan = mysqli_fetch_assoc($jurusan_result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($jurusan['nama_jurusan']) . "</td>";
                        
                        foreach ($kriteria_list as $kriteria) {
                            $id_jurusan = $jurusan['id_jurusan'];
                            $id_kriteria = $kriteria['id_kriteria'];

                            // --- PENAMBAHAN LOGIKA DI SINI ---
                            // Jika kriteria yang sedang di-loop adalah C4, tampilkan teks khusus.
                            if ($kriteria['kode_kriteria'] === 'C4') {
                                echo "<td style='text-align:center; font-style:italic; color:#888;'>[Dihitung Dinamis]</td>";
                            } else {
                                // Jika bukan C4, jalankan logika seperti biasa (cari di nilai_matriks)
                                $nilai = isset($nilai_matriks[$id_jurusan][$id_kriteria]) ? $nilai_matriks[$id_jurusan][$id_kriteria] : '-';
                                echo "<td style='text-align:center;'>" . htmlspecialchars($nilai) . "</td>";
                            }
                        }

                        echo "<td>";
                        echo "<a href='nilai.php?id=" . $jurusan['id_jurusan'] . "' class='btn'>Input Nilai</a>";
                        echo "<a href='edit.php?id=" . $jurusan['id_jurusan'] . "' class='btn'>Edit</a>";
                        echo "<a href='hapus.php?id=" . $jurusan['id_jurusan'] . "' class='btn' onclick='return confirm(\"Yakin?\")'>Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    $colspan = 2 + count($kriteria_list) + 1;
                    echo "<tr><td colspan='" . $colspan . "' style='text-align:center;'>Belum ada data jurusan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>