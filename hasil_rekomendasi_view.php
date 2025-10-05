<?php
// ======================================================
// FILE VIEW: hasil_rekomendasi_view.php (VERSI SUPER LENGKAP)
// Menampilkan semua tahapan perhitungan secara transparan
// ======================================================

// Helper array untuk mengubah nilai Likert kembali ke teks
$likert_map_reverse = [
    20 => 'Sangat Tidak Penting',
    40 => 'Tidak Penting',
    60 => 'Cukup Penting',
    80 => 'Penting',
    100 => 'Sangat Penting'
];
?>

<div class="card shadow-lg border-0">
    <div class="card-body p-4 p-md-5">
        <h1 class="card-title text-center display-6 fw-bold">Hasil Rekomendasi Jurusan</h1>
        <p class="card-text text-center text-muted mb-4">Perhitungan ini didasarkan pada nilai rapor dan preferensi prioritasmu.</p>

        <div class="list-group">
            <?php 
            if (empty($hasil_akhir)) {
                echo "<div class='alert alert-warning text-center'>Tidak ada data jurusan yang bisa dihitung.</div>";
            } else {
                $rank = 1;
                foreach ($hasil_akhir as $id_jurusan => $skor): 
                $jurusan = $jurusan_list[$id_jurusan];
            ?>
                <div class="list-group-item list-group-item-action p-3">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span class="fs-2 fw-bold text-unper me-4">#<?php echo $rank++; ?></span>
                            <div>
                                <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></h5>
                                <p class="mb-1 text-muted"><?php echo htmlspecialchars($jurusan['fakultas']); ?></p>
                            </div>
                        </div>
                        <span class="badge bg-success rounded-pill fs-6">Skor: <?php echo round($skor, 4); ?></span>
                    </div>
                </div>
            <?php endforeach; 
            }
            ?>
        </div>

        <div class="accordion mt-5" id="accordionCalculation">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        Lihat Proses Perhitungan Selengkapnya
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionCalculation">
                    <div class="accordion-body">
                        
                        <div class="mb-4">
                            <h4 class="text-unper">Tahap 1: Preferensi Bobot Mentah Anda</h4>
                            <p class="text-muted small">Ini adalah pilihan asli yang kamu masukkan di form sebelumnya beserta nilai mentahnya.</p>
                            <table class="table table-sm table-bordered">
                                <thead class="table-light"><tr><th>Kode</th><th>Kriteria</th><th>Pilihan Anda</th><th>Nilai Mentah</th></tr></thead>
                                <tbody>
                                <?php foreach($bobot_user_mentah as $kode => $nilai_mentah): ?>
                                <tr>
                                    <td><?php echo $kode; ?></td>
                                    <td><?php echo $kriteria_list[$kode]['nama_kriteria']; ?></td>
                                    <td><i>"<?php echo $likert_map_reverse[$nilai_mentah]; ?>"</i></td>
                                    <td><?php echo $nilai_mentah; ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <tr class="table-group-divider"><td colspan="3" class="text-end fw-bold">Total Nilai Mentah</td><td class="fw-bold"><?php echo $total_bobot_user; ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-unper">Tahap 2: Proses Normalisasi Bobot (W)</h4>
                            <p class="text-muted small">Sistem mengubah nilai mentah menjadi persentase proporsional agar totalnya 100%. Rumusnya: <code>(Nilai Mentah / Total Nilai Mentah) * 100%</code></p>
                            <p class="text-muted small">Contoh perhitungan untuk C1: <code>(<?php echo $bobot_user_mentah['C1']; ?> / <?php echo $total_bobot_user; ?>) * 100% = <?php echo round($bobot_final['C1'], 2); ?>%</code></p>
                            <table class="table table-sm table-bordered">
                                <thead class="table-light"><tr><th>Kode</th><th>Nama Kriteria</th><th>Bobot Final (%)</th></tr></thead>
                                <tbody>
                                <?php foreach($bobot_final as $kode => $bobot): ?>
                                <tr>
                                    <td><?php echo $kode; ?></td>
                                    <td><?php echo $kriteria_list[$kode]['nama_kriteria']; ?></td>
                                    <td class="fw-bold"><?php echo round($bobot, 2); ?>%</td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-unper">Tahap 3: Matriks Keputusan (X)</h4>
                             <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light"><tr><th>Jurusan</th><?php foreach(array_keys($bobot_final) as $kode) echo "<th>$kode</th>"; ?></tr></thead>
                                <tbody>
                                <?php foreach($jurusan_list as $id_jurusan => $jurusan): ?>
                                <tr><td><?php echo $jurusan['nama_jurusan']; ?></td><?php foreach(array_keys($bobot_final) as $kode): ?><td><?php echo isset($nilai_matriks[$id_jurusan][$kode]) ? round($nilai_matriks[$id_jurusan][$kode],2) : '-'; ?></td><?php endforeach; ?></tr><?php endforeach; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-unper">Tahap 4: Matriks Normalisasi (R)</h4>
                            <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light"><tr><th>Jurusan</th><?php foreach(array_keys($bobot_final) as $kode) echo "<th>$kode</th>"; ?></tr></thead>
                                <tbody>
                                <?php foreach($jurusan_list as $id_jurusan => $jurusan): ?>
                                <tr><td><?php echo $jurusan['nama_jurusan']; ?></td><?php foreach(array_keys($bobot_final) as $kode): ?><td><?php echo round($matriks_normalisasi[$id_jurusan][$kode], 3); ?></td><?php endforeach; ?></tr><?php endforeach; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4 class="text-unper">Tahap 5: Rincian Perhitungan Skor Akhir (V)</h4>
                            <?php foreach($hasil_akhir as $id_jurusan => $skor): ?>
                                <div class="mt-3">
                                    <h6 class="fw-bold"><?php echo htmlspecialchars($jurusan_list[$id_jurusan]['nama_jurusan']); ?></h6>
                                    <div class="small p-3 bg-light border rounded" style="font-family: 'Courier New', monospace; line-height:1.6; word-wrap: break-word;">
                                        V = 
                                        <?php 
                                        $calculation_string = [];
                                        foreach ($bobot_final as $kode => $bobot) {
                                            $R = $matriks_normalisasi[$id_jurusan][$kode];
                                            $W = $bobot / 100;
                                            $calculation_string[] = "(".round($R, 3)."*".round($W, 3).")";
                                        }
                                        echo implode(" + ", $calculation_string);
                                        ?>
                                        <br>
                                        <strong class="text-success">V = <?php echo round($skor, 4); ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
             <a href="index.php" class="btn btn-secondary">Ulangi Perhitungan</a>
        </div>
    </div>
</div>