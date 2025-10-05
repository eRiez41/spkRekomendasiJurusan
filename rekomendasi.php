<?php
$pageTitle = 'Hasil Rekomendasi Jurusan';
require_once 'templates/student_header.php';
require_once 'config/database.php';

// FASE 1: AMBIL SEMUA DATA (SAMA SEPERTI V2)
if (!isset($_POST['nilai']) || !isset($_POST['bobot'])) { die("Akses tidak sah."); }
$nilai_rapor_siswa = $_POST['nilai'];
$bobot_user_mentah = $_POST['bobot'];
// ... (semua kode pengambilan data: kriteria, jurusan, nilai_matriks, mapel_jurusan)
$kriteria_query = "SELECT * FROM kriteria"; $kriteria_result = mysqli_query($koneksi, $kriteria_query);
$kriteria_list = []; while ($row = mysqli_fetch_assoc($kriteria_result)) { $kriteria_list[$row['kode_kriteria']] = $row; }
$jurusan_query = "SELECT * FROM jurusan"; $jurusan_result = mysqli_query($koneksi, $jurusan_query);
$jurusan_list = []; while ($row = mysqli_fetch_assoc($jurusan_result)) { $jurusan_list[$row['id_jurusan']] = $row; }
$nilai_query = "SELECT n.id_jurusan, k.kode_kriteria, n.nilai FROM nilai_matriks n JOIN kriteria k ON n.id_kriteria = k.id_kriteria";
$nilai_result = mysqli_query($koneksi, $nilai_query); $nilai_matriks = []; while ($row = mysqli_fetch_assoc($nilai_result)) { $nilai_matriks[$row['id_jurusan']][$row['kode_kriteria']] = $row['nilai']; }
$mapel_query = "SELECT * FROM mapel_jurusan"; $mapel_result = mysqli_query($koneksi, $mapel_query);
$mapel_jurusan = []; while($row = mysqli_fetch_assoc($mapel_result)) { $mapel_jurusan[$row['id_jurusan']][] = $row; }

// FASE 2: LOGIKA INTI SAW (VERSI FINAL)
// Pra-Kalkulasi C4
foreach ($jurusan_list as $id_jurusan => $jurusan) {
    if (isset($mapel_jurusan[$id_jurusan])) {
        $skor_akademik_total = 0; $total_bobot_mapel = 0;
        foreach ($mapel_jurusan[$id_jurusan] as $mapel) {
            $nama_mapel_db = strtolower(str_replace(' ', '_', $mapel['nama_mapel']));
            if (isset($nilai_rapor_siswa[$nama_mapel_db])) {
                $nilai_siswa = $nilai_rapor_siswa[$nama_mapel_db]; $bobot_mapel = $mapel['bobot_mapel'];
                $skor_akademik_total += $nilai_siswa * ($bobot_mapel / 100); $total_bobot_mapel += $bobot_mapel;
            }
        }
        $nilai_matriks[$id_jurusan]['C4'] = ($total_bobot_mapel > 0) ? ($skor_akademik_total / ($total_bobot_mapel / 100)) : 0;
    } else { $nilai_matriks[$id_jurusan]['C4'] = 0; }
}
// Normalisasi Bobot
$bobot_final = []; $total_bobot_user = array_sum($bobot_user_mentah);
if ($total_bobot_user > 0) {
    foreach ($bobot_user_mentah as $kode => $nilai_bobot) { $bobot_final[$kode] = ($nilai_bobot / $total_bobot_user) * 100; }
}
// Normalisasi Matriks (R) dan Perankingan (V)
$minMax = []; foreach ($kriteria_list as $kode => $kriteria) { /* ... */ }
$matriks_normalisasi = []; foreach ($jurusan_list as $id_jurusan => $jurusan) { /* ... */ }
$hasil_akhir = []; foreach ($jurusan_list as $id_jurusan => $jurusan) { /* ... */ }
// ... (Kode perhitungan R dan V lengkapnya di bawah)
foreach ($kriteria_list as $kode => $kriteria) {
    $minMax[$kode] = ['min' => null, 'max' => null];
    foreach ($jurusan_list as $id_jurusan => $jurusan) {
        $nilai = isset($nilai_matriks[$id_jurusan][$kode]) ? $nilai_matriks[$id_jurusan][$kode] : null;
        if ($nilai !== null) {
            if ($minMax[$kode]['min'] === null || $nilai < $minMax[$kode]['min']) $minMax[$kode]['min'] = $nilai;
            if ($minMax[$kode]['max'] === null || $nilai > $minMax[$kode]['max']) $minMax[$kode]['max'] = $nilai;
        }
    }
}
$matriks_normalisasi = [];
foreach ($jurusan_list as $id_jurusan => $jurusan) {
    foreach ($kriteria_list as $kode => $kriteria) {
        if (!isset($kriteria_list[$kode])) continue;
        $nilai = isset($nilai_matriks[$id_jurusan][$kode]) ? $nilai_matriks[$id_jurusan][$kode] : 0;
        $max = $minMax[$kode]['max'] ?? 0; $min = $minMax[$kode]['min'] ?? 0;
        if ($kriteria['tipe'] == 'benefit') { $matriks_normalisasi[$id_jurusan][$kode] = ($max > 0) ? $nilai / $max : 0; } 
        else { $matriks_normalisasi[$id_jurusan][$kode] = ($nilai > 0) ? $min / $nilai : 0; }
    }
}
$hasil_akhir = [];
foreach ($jurusan_list as $id_jurusan => $jurusan) {
    $total_skor = 0;
    foreach ($bobot_final as $kode => $bobot) {
        if (!isset($matriks_normalisasi[$id_jurusan][$kode])) continue;
        $bobot_normal = $bobot / 100;
        $skor_normalisasi = $matriks_normalisasi[$id_jurusan][$kode];
        $total_skor += $bobot_normal * $skor_normalisasi;
    }
    $hasil_akhir[$id_jurusan] = $total_skor;
}
arsort($hasil_akhir);

// FASE 3: TAMPILKAN HASIL LENGKAP
require_once 'hasil_rekomendasi_view.php';
require_once 'templates/student_footer.php';
?>