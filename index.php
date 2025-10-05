<?php
// Menyiapkan judul halaman untuk dipanggil di header
$pageTitle = 'Temukan Jurusan Impianmu';

// Memanggil komponen header
require_once 'templates/student_header.php'; 
?>

<div class="card shadow-lg border-0">
    <div class="card-body p-4 p-md-5">
        <h1 class="card-title text-center display-6 fw-bold">Temukan Jurusan Impianmu</h1>
        <p class="card-text text-center text-muted mb-4">Isi nilaimu dan atur prioritas untuk mendapatkan rekomendasi jurusan yang paling cocok.</p>

        <form action="rekomendasi.php" method="POST">
            
            <div class="border-top pt-4 mb-4">
                <h3 class="fs-5 fw-semibold mb-3 text-unper">Langkah 1: Input Nilai Rapor</h3>
                <p class="text-muted small">Masukkan nilai rata-rata rapormu (skala 0-100) untuk mata pelajaran berikut.</p>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nilai_matematika" class="form-label fw-bold">Matematika</label>
                        <input type="number" class="form-control" name="nilai[matematika]" id="nilai_matematika" min="0" max="100" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nilai_bahasa_inggris" class="form-label fw-bold">Bahasa Inggris</label>
                        <input type="number" class="form-control" name="nilai[bahasa_inggris]" id="nilai_bahasa_inggris" min="0" max="100" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nilai_fisika" class="form-label fw-bold">Fisika</label>
                        <input type="number" class="form-control" name="nilai[fisika]" id="nilai_fisika" min="0" max="100" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nilai_ekonomi" class="form-label fw-bold">Ekonomi</label>
                        <input type="number" class="form-control" name="nilai[ekonomi]" id="nilai_ekonomi" min="0" max="100" required>
                    </div>
                </div>
            </div>

            <div class="border-top pt-4 mb-4">
                <h3 class="fs-5 fw-semibold mb-3 text-unper">Langkah 2: Atur Prioritas</h3>
                <p class="text-muted small">Seberapa penting setiap aspek berikut ini bagi pilihan jurusanmu?</p>
                
                <?php
                // Daftar 6 kriteria final yang akan dinilai oleh pengguna
                $kriteria_bobot = [
                    'C1' => 'Prospek Karir Setelah Lulus',
                    'C2' => 'Biaya Tambahan yang Terjangkau',
                    'C3' => 'Peluang Diterima (Persaingan Rendah)',
                    'C4' => 'Kecocokan Nilai Akademik dengan Jurusan',
                    'C5' => 'Minat pada Hal Analitis & Teknis',
                    'C6' => 'Minat pada Hal Sosial & Kreatif'
                ];
                // Skala Likert dan nilainya
                $skala_likert = ['Sangat Tidak Penting' => 20, 'Tidak Penting' => 40, 'Cukup Penting' => 60, 'Penting' => 80, 'Sangat Penting' => 100];
                ?>

                <?php foreach ($kriteria_bobot as $kode => $nama): ?>
                <div class="mb-4">
                    <label class="form-label fw-bold"><?php echo $nama; ?></label>
                    <div class="d-flex justify-content-between flex-wrap">
                        <?php foreach ($skala_likert as $label => $nilai): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="bobot[<?php echo $kode; ?>]" id="radio_<?php echo $kode . '_' . $nilai; ?>" value="<?php echo $nilai; ?>" <?php if ($nilai == 60) echo 'checked'; ?>>
                            <label class="form-check-label" for="radio_<?php echo $kode . '_' . $nilai; ?>"><?php echo $label; ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="d-grid mt-5">
                <button type="submit" class="btn btn-unper btn-lg fw-bold">Dapatkan Rekomendasi!</button>
            </div>
        </form>
    </div>
</div>

<?php 
// Memanggil komponen footer
require_once 'templates/student_footer.php'; 
?>