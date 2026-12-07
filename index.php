<?php
// Memulai session agar data siswa tetap tersimpan selama browser digunakan.
session_start();

// Menyiapkan data dummy awal: tiga siswa lulus dan dua siswa tidak lulus.
// Versi data digunakan agar contoh data terbaru dimuat saat aplikasi diperbarui.
if (!isset($_SESSION['versi_data_dummy']) || $_SESSION['versi_data_dummy'] !== 2) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi', 'matematika' => 75, 'bahasa' => 85, 'ipa' => 90],
        ['nama' => 'Citra', 'matematika' => 60, 'bahasa' => 50, 'ipa' => 60],
        ['nama' => 'Ayu', 'matematika' => 70, 'bahasa' => 80, 'ipa' => 85],
        ['nama' => 'Rizky', 'matematika' => 68, 'bahasa' => 65, 'ipa' => 55],
        ['nama' => 'Anang', 'matematika' => 90, 'bahasa' => 85, 'ipa' => 90]
    ];
    $_SESSION['versi_data_dummy'] = 2;
}

// Menambahkan data siswa ketika formulir dikirim menggunakan metode POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    // Mengambil nama siswa dari formulir dan menghapus spasi di awal/akhir.
    $nama = trim($_POST['nama'] ?? '');
    // Mengambil nilai Matematika dari formulir.
    $matematika = filter_input(INPUT_POST, 'matematika', FILTER_VALIDATE_INT);
    // Mengambil nilai Bahasa dari formulir.
    $bahasa = filter_input(INPUT_POST, 'bahasa', FILTER_VALIDATE_INT);
    // Mengambil nilai IPA dari formulir.
    $ipa = filter_input(INPUT_POST, 'ipa', FILTER_VALIDATE_INT);

    // Memastikan nama terisi dan semua nilai berupa angka dari 0 sampai 100.
    if ($nama !== '' && $matematika !== false && $bahasa !== false && $ipa !== false
        && $matematika !== null && $bahasa !== null && $ipa !== null
        && $matematika >= 0 && $matematika <= 100
        && $bahasa >= 0 && $bahasa <= 100
        && $ipa >= 0 && $ipa <= 100) {
        // Menyimpan data siswa baru ke dalam session.
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => $matematika,
            'bahasa' => $bahasa,
            'ipa' => $ipa
        ];
        // Mengarahkan kembali ke halaman utama agar formulir tidak terkirim ulang.
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        // Menghentikan proses setelah pengalihan halaman.
        exit;
    } else {
        // Menyiapkan pesan kesalahan jika input tidak sesuai.
        $error = 'Isi nama dan masukkan semua nilai berupa angka 0–100.';
    }
}

// Menghapus seluruh data siswa ketika tombol reset ditekan.
if (isset($_GET['reset'])) {
    // Mengosongkan daftar siswa dalam session.
    $_SESSION['siswa'] = [];
    // Mengarahkan kembali ke halaman utama.
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    // Menghentikan proses setelah pengalihan halaman.
    exit;
}

// Mengambil daftar siswa dari session untuk ditampilkan.
$siswa = $_SESSION['siswa'];
// Menyiapkan variabel untuk menyimpan jumlah seluruh nilai.
$totalSemuaNilai = 0;
// Menyiapkan variabel untuk menyimpan jumlah seluruh mata pelajaran yang dinilai.
$jumlahNilai = count($siswa) * 3;
// Menyiapkan variabel nilai tertinggi.
$nilaiTertinggi = null;
// Menyiapkan variabel nilai terendah.
$nilaiTerendah = null;
$jumlahTidakLulus = 0;

// Menghitung total, rata-rata, nilai tertinggi, dan nilai terendah setiap siswa.
foreach ($siswa as $index => $data) {
    // Menjumlahkan tiga nilai mata pelajaran siswa.
    $total = $data['matematika'] + $data['bahasa'] + $data['ipa'];
    // Menghitung rata-rata tiga mata pelajaran.
    $rataRata = $total / 3;
    // Menentukan status kelulusan berdasarkan rata-rata minimal 70.
    $status = $rataRata >= 70 ? 'Lulus' : 'Tidak Lulus';
    // Menyimpan hasil perhitungan agar dapat digunakan pada tabel dan halaman detail.
    $siswa[$index]['total'] = $total;
    // Menyimpan rata-rata siswa.
    $siswa[$index]['rata_rata'] = $rataRata;
    // Menyimpan status kelulusan siswa.
    $siswa[$index]['status'] = $status;
    if ($status === 'Tidak Lulus') {
        $jumlahTidakLulus++;
    }
    // Menambahkan total nilai siswa ke total keseluruhan.
    $totalSemuaNilai += $total;
    // Mengambil nilai tertinggi dari tiga mata pelajaran siswa.
    $tertinggiSiswa = max($data['matematika'], $data['bahasa'], $data['ipa']);
    // Mengambil nilai terendah dari tiga mata pelajaran siswa.
    $terendahSiswa = min($data['matematika'], $data['bahasa'], $data['ipa']);
    // Memperbarui nilai tertinggi keseluruhan jika ditemukan nilai lebih besar.
    $nilaiTertinggi = $nilaiTertinggi === null ? $tertinggiSiswa : max($nilaiTertinggi, $tertinggiSiswa);
    // Memperbarui nilai terendah keseluruhan jika ditemukan nilai lebih kecil.
    $nilaiTerendah = $nilaiTerendah === null ? $terendahSiswa : min($nilaiTerendah, $terendahSiswa);
}

// Menghitung rata-rata seluruh nilai yang telah dimasukkan.
$rataRataKelas = $jumlahNilai > 0 ? $totalSemuaNilai / $jumlahNilai : 0;
// Mengambil nomor siswa yang diminta pada halaman detail.
$detailId = isset($_GET['detail']) ? (int) $_GET['detail'] : -1;
// Memastikan nomor detail menunjuk pada data siswa yang tersedia.
$detailSiswa = ($detailId >= 0 && isset($siswa[$detailId])) ? $siswa[$detailId] : null;
?>
<!DOCTYPE html>
<!-- Menentukan dokumen menggunakan standar HTML5. -->
<html lang="id">
<!-- Membuka bagian kepala dokumen. -->
<head>
    <!-- Mengatur karakter agar mendukung huruf dan simbol Indonesia. -->
    <meta charset="UTF-8">
    <!-- Mengatur tampilan agar responsif pada ponsel dan komputer. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menentukan judul tab browser. -->
    <title>Aplikasi Pengolahan Nilai Siswa</title>
    <!-- Menghubungkan font Inter dari Google Fonts. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!-- Menghubungkan domain font Google. -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Memuat font Inter untuk tampilan halaman. -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Memulai aturan desain halaman. -->
    <link rel="stylesheet" href="style.css">
<!-- Menutup bagian kepala dokumen. -->
</head>
<!-- Membuka isi halaman. -->
<body>
    <!-- Membuat pembungkus utama halaman. -->
    <main class="container">
        <!-- Menampilkan identitas aplikasi. -->
        <header class="card header">
            <!-- Menampilkan lambang aplikasi. -->
            <div class="logo"><img src="assets/xsata.png" alt="Logo Aplikasi Pengolahan Nilai Siswa"></div>
            <!-- Menampilkan nama aplikasi. -->
            <h1>Aplikasi Pengolahan Nilai Siswa</h1>
            <!-- Menampilkan nama sekolah dan keterangan aplikasi. -->
            <p class="subtitle">Sistem Informasi Penilaian Siswa · Tahun Ajaran 2026/2027</p>
        <!-- Menutup bagian identitas aplikasi. -->
        </header>
        <!-- Menampilkan garis pemisah. -->
        <div class="line"></div>

        <?php if ($detailSiswa !== null): ?>
            <!-- Menampilkan halaman detail ketika tombol Detail dipilih. -->
            <section class="card section detail-box">
                <!-- Menampilkan judul halaman detail. -->
                <h2>Detail Nilai Siswa</h2>
                <!-- Menampilkan tabel nilai lengkap siswa. -->
                <div class="table-wrap">
                    <!-- Membuka tabel detail. -->
                    <table>
                        <!-- Menampilkan judul kolom detail. -->
                        <thead><tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th></tr></thead>
                        <!-- Menampilkan isi detail siswa terpilih. -->
                        <tbody><tr>
                            <!-- Menampilkan nama siswa dengan aman. -->
                            <td><?= htmlspecialchars($detailSiswa['nama']) ?></td>
                            <!-- Menampilkan nilai Matematika. -->
                            <td><?= $detailSiswa['matematika'] ?></td>
                            <!-- Menampilkan nilai Bahasa. -->
                            <td><?= $detailSiswa['bahasa'] ?></td>
                            <!-- Menampilkan nilai IPA. -->
                            <td><?= $detailSiswa['ipa'] ?></td>
                            <!-- Menampilkan nilai rata-rata. -->
                            <td><?= number_format($detailSiswa['rata_rata'], 2, ',', '.') ?></td>
                            <!-- Menampilkan status kelulusan. -->
                            <td class="<?= $detailSiswa['status'] === 'Lulus' ? 'lulus' : 'tidak-lulus' ?>"><?= $detailSiswa['status'] ?></td>
                        <!-- Menutup baris detail. -->
                        </tr></tbody>
                    <!-- Menutup tabel detail. -->
                    </table>
                <!-- Menutup pembungkus tabel. -->
                </div>
                <!-- Menampilkan nilai total siswa. -->
                <div class="detail-summary">
                    <!-- Menampilkan kotak total nilai. -->
                    <div class="detail-item"><small>Nilai Total</small><strong><?= $detailSiswa['total'] ?></strong></div>
                    <!-- Menampilkan kotak rata-rata. -->
                    <div class="detail-item"><small>Nilai Rata-rata</small><strong><?= number_format($detailSiswa['rata_rata'], 2, ',', '.') ?></strong></div>
                    <!-- Menampilkan kotak status. -->
                    <div class="detail-item"><small>Status</small><strong class="<?= $detailSiswa['status'] === 'Lulus' ? 'lulus' : 'tidak-lulus' ?>"><?= $detailSiswa['status'] ?></strong></div>
                <!-- Menutup ringkasan detail. -->
                </div>
                <!-- Menampilkan tombol kembali ke daftar nilai. -->
                <p style="margin:22px 0 0;"><a class="button" href="<?= htmlspecialchars(strtok($_SERVER['REQUEST_URI'], '?')) ?>">Kembali ke Daftar</a></p>
            <!-- Menutup halaman detail. -->
            </section>
        <?php else: ?>
            <!-- Menampilkan formulir tambah siswa pada halaman utama. -->
            <section class="card section">
                <!-- Menampilkan judul formulir. -->
                <h2>Tambah Data Nilai Siswa</h2>
                <!-- Membuka formulir input siswa. -->
                <form method="POST" class="form-grid">
                    <!-- Membuat input nama siswa. -->
                    <div><label for="nama">Nama Siswa</label><input id="nama" name="nama" type="text" placeholder="Masukkan nama siswa" required></div>
                    <!-- Membuat input nilai Matematika. -->
                    <div><label for="matematika">Nilai Matematika</label><input id="matematika" name="matematika" type="number" min="0" max="100" placeholder="0 - 100" required></div>
                    <!-- Membuat input nilai Bahasa. -->
                    <div><label for="bahasa">Nilai Bahasa</label><input id="bahasa" name="bahasa" type="number" min="0" max="100" placeholder="0 - 100" required></div>
                    <!-- Membuat input nilai IPA. -->
                    <div><label for="ipa">Nilai IPA</label><input id="ipa" name="ipa" type="number" min="0" max="100" placeholder="0 - 100" required></div>
                    <!-- Membuat tombol untuk mengirim data. -->
                    <div><button type="submit" name="tambah" value="1">+ Tambah Data</button></div>
                <!-- Menutup formulir input. -->
                </form>
                <!-- Menampilkan pesan kesalahan jika input tidak valid. -->
                <?php if (isset($error)): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
            <!-- Menutup bagian formulir. -->
            </section>

            <!-- Menampilkan ringkasan statistik kelas. -->
            <section class="stats">
                <!-- Menampilkan jumlah siswa. -->
                <div class="stat"><div class="stat-label">Jumlah Siswa</div><div class="stat-value"><?= count($siswa) ?></div></div>
                <!-- Menampilkan nilai tertinggi dari seluruh mata pelajaran. -->
                <div class="stat"><div class="stat-label">Nilai Tertinggi</div><div class="stat-value"><?= $nilaiTertinggi === null ? '-' : $nilaiTertinggi ?></div></div>
                <!-- Menampilkan nilai terendah dari seluruh mata pelajaran. -->
                <div class="stat"><div class="stat-label">Nilai Terendah</div><div class="stat-value"><?= $nilaiTerendah === null ? '-' : $nilaiTerendah ?></div></div>
                <!-- Menampilkan rata-rata seluruh nilai kelas. -->
                <div class="stat"><div class="stat-label">Rata-rata Kelas</div><div class="stat-value"><?= $jumlahNilai > 0 ? number_format($rataRataKelas, 2, ',', '.') : '-' ?></div></div>
                <div class="stat"><div class="stat-label">Tidak Lulus</div><div class="stat-value tidak-lulus"><?= $jumlahTidakLulus ?></div></div>
            <!-- Menutup ringkasan statistik. -->
            </section>

            <!-- Menampilkan tabel daftar nilai siswa. -->
            <section class="card section">
                <!-- Menampilkan judul daftar nilai. -->
                <h2>Daftar Nilai Siswa</h2>
                <!-- Membuat tabel dapat digeser pada layar kecil. -->
                <div class="table-wrap">
                    <!-- Membuka tabel daftar siswa. -->
                    <table>
                        <!-- Menampilkan nama setiap kolom. -->
                        <thead><tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr></thead>
                        <!-- Membuka isi tabel. -->
                        <tbody>
                            <?php if (count($siswa) === 0): ?>
                                <!-- Menampilkan pesan jika belum ada data siswa. -->
                                <tr><td colspan="8" style="text-align:center;color:#8791a2;">Belum ada data siswa.</td></tr>
                            <?php else: ?>
                                <!-- Mengulang data siswa untuk membuat baris tabel. -->
                                <?php foreach ($siswa as $index => $data): ?>
                                    <!-- Menampilkan satu baris data siswa. -->
                                    <tr>
                                        <!-- Menampilkan nomor urut siswa. -->
                                        <td><?= $index + 1 ?></td>
                                        <!-- Menampilkan nama siswa dengan aman. -->
                                        <td><?= htmlspecialchars($data['nama']) ?></td>
                                        <!-- Menampilkan nilai Matematika. -->
                                        <td><?= $data['matematika'] ?></td>
                                        <!-- Menampilkan nilai Bahasa. -->
                                        <td><?= $data['bahasa'] ?></td>
                                        <!-- Menampilkan nilai IPA. -->
                                        <td><?= $data['ipa'] ?></td>
                                        <!-- Menampilkan rata-rata siswa. -->
                                        <td><?= number_format($data['rata_rata'], 2, ',', '.') ?></td>
                                        <!-- Menampilkan status kelulusan siswa. -->
                                        <td class="<?= $data['status'] === 'Lulus' ? 'lulus' : 'tidak-lulus' ?>"><?= $data['status'] ?></td>
                                        <!-- Menampilkan tautan ke halaman detail siswa. -->
                                        <td><a class="detail-link" href="?detail=<?= $index ?>">Detail</a></td>
                                    <!-- Menutup baris data siswa. -->
                                    </tr>
                                <!-- Mengakhiri pengulangan siswa. -->
                                <?php endforeach; ?>
                            <!-- Mengakhiri kondisi data kosong. -->
                            <?php endif; ?>
                        <!-- Menutup isi tabel. -->
                        </tbody>
                    <!-- Menutup tabel. -->
                    </table>
                <!-- Menutup pembungkus tabel. -->
                </div>
                <!-- Menampilkan tombol untuk mengosongkan data siswa. -->
                <p style="margin:18px 0 0;"><a class="button" href="?reset=1" onclick="return confirm('Hapus semua data siswa?')" style="background:#64748b;">Reset Data</a></p>
            <!-- Menutup bagian daftar nilai. -->
            </section>
        <!-- Mengakhiri kondisi halaman utama/detail. -->
        <?php endif; ?>

        <!-- Menampilkan catatan kaki aplikasi. -->
        <footer class="footer">Aplikasi Pengolahan Nilai Siswa · Dibuat menggunakan PHP, HTML, dan CSS</footer>
    <!-- Menutup pembungkus utama. -->
    </main>
<!-- Menutup isi halaman. -->
</body>
<!-- Menutup dokumen HTML. -->
</html>
