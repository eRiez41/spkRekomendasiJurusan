<?php
$currentPage = 'kriteria';
$pageTitle = 'Manajemen Kriteria';
require_once '../../templates/admin_header.php';
require_once '../../config/database.php';

$query = "SELECT * FROM kriteria ORDER BY id_kriteria ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="card">
    <h2>Daftar Kriteria</h2>
    <a href="tambah.php" class="btn btn-tambah">Tambah Kriteria Baru</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Tipe</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $no++ . "</td>";
                        echo "<td>" . htmlspecialchars($row['kode_kriteria']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nama_kriteria']) . "</td>";
                        echo "<td>" . ucfirst(htmlspecialchars($row['tipe'])) . "</td>";
                        echo "<td>";
                        echo "<a href='edit.php?id=" . $row['id_kriteria'] . "' class='btn'>Edit</a>";
                        echo "<a href='hapus.php?id=" . $row['id_kriteria'] . "' class='btn' onclick='return confirm(\"Apakah Anda yakin ingin menghapus kriteria ini?\")'>Hapus</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data kriteria.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
require_once '../../templates/admin_footer.php';
?>