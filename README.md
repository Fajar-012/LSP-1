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


/* =========================================================
   STYLE.CSS - APLIKASI PENGOLAHAN NILAI SISWA
   Mengatur tampilan, warna, layout, tabel, dan responsivitas.
   ========================================================= */

/* 1. PENGATURAN DASAR HALAMAN */
:root {
    font-family: 'Inter', Arial, sans-serif;
    color: #172033;
    background: #f4f7fb;
}

/* Menghitung padding dan border ke dalam ukuran elemen */
* {
    box-sizing: border-box;
}

/* Mengatur tampilan dasar halaman */
body {
    margin: 0;
    background: #f4f7fb;
}

/* Pembungkus utama agar konten berada di tengah */
.container {
    width: min(1120px, calc(100% - 36px));
    margin: 36px auto;
}

/* 2. KARTU DAN HEADER */

/* Tampilan umum kartu */
.card {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 16px;
    box-shadow: 0 8px 28px rgba(20, 35, 60, .05);
}

/* Bagian kepala aplikasi */
.header {
    text-align: center;
    padding: 28px 20px 22px;
}

/* Kotak tempat logo */
.logo {
    width: 80px;
    height: 80px;
    margin: 0 auto 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border: none;
    box-shadow: none;
}

/* Gambar logo menyesuaikan kotaknya tanpa terpotong */
.logo img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 0;
    background: transparent;
}

/* Judul utama aplikasi */
h1 {
    margin: 0;
    font-size: clamp(21px, 4vw, 28px);
    letter-spacing: -.7px;
}

/* Keterangan di bawah judul */
.subtitle {
    margin: 8px 0 0;
    color: #738096;
    font-size: 13px;
}

/* Garis pemisah di bawah header */
.line {
    height: 3px;
    margin: 0 22px;
    background: #172033;
    border-radius: 5px;
}

/* 3. BAGIAN FORMULIR DAN INPUT */

/* Jarak bagian dalam setiap section */
.section {
    padding: 24px;
    margin-top: 20px;
}

/* Judul pada setiap bagian */
h2 {
    margin: 0 0 18px;
    font-size: 18px;
}

/* Formulir tersusun dalam empat kolom */
.form-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
    align-items: end;
}

/* Label pada setiap input */
label {
    display: block;
    margin-bottom: 7px;
    color: #596579;
    font-size: 12px;
    font-weight: 600;
}

/* Kotak input data siswa */
input {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    outline: none;
    font: inherit;
    font-size: 13px;
}

/* Efek saat input sedang dipilih */
input:focus {
    border-color: #16834b;
    box-shadow: 0 0 0 3px rgba(22, 131, 75, .1);
}

/* Tampilan tombol dan tautan bergaya tombol */
button, .button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 42px;
    padding: 0 17px;
    border: 0;
    border-radius: 9px;
    background: #16834b;
    color: white;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

/* Efek ketika kursor diarahkan ke tombol */
button:hover, .button:hover {
    background: #116b3c;
}

/* Pesan kesalahan pada formulir */
.error {
    margin: 14px 0 0;
    color: #c03945;
    font-size: 13px;
}

/* 4. RINGKASAN STATISTIK */

/* Lima kotak statistik sejajar dalam satu baris pada layar lebar */
.stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-top: 20px;
}

/* Tampilan masing-masing kotak statistik */
.stat {
    min-width: 0;
    padding: 18px;
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 14px;
}

/* Label statistik */
.stat-label {
    color: #78849a;
    font-size: 12px;
}

/* Angka statistik */
.stat-value {
    margin-top: 9px;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -.7px;
}

/* 5. TABEL DATA SISWA */

/* Membuat tabel bisa digeser secara horizontal di layar kecil */
.table-wrap {
    width: 100%;
    overflow-x: auto;
}

/* Pengaturan dasar tabel */
table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
    font-size: 12px;
}

/* Sel judul dan isi tabel */
th, td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf0f5;
    text-align: left;
}

/* Baris judul kolom tabel */
th {
    background: #f7f9fc;
    color: #647086;
    font-size: 11px;
    font-weight: 700;
}

/* Tautan untuk membuka detail siswa */
.detail-link {
    color: #315ccf;
    font-weight: 700;
    text-decoration: none;
}

/* Warna hijau untuk status lulus */
.lulus {
    color: #16834b;
    font-weight: 700;
}

/* Warna merah untuk status tidak lulus */
.tidak-lulus {
    color: #d04444;
    font-weight: 700;
}

/* 6. HALAMAN DETAIL SISWA */

/* Membatasi lebar halaman detail dan meletakkannya di tengah */
.detail-box {
    max-width: 720px;
    margin: 24px auto;
}

/* Susunan kotak ringkasan nilai pada halaman detail */
.detail-summary {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
}

/* Tampilan masing-masing kotak detail */
.detail-item {
    flex: 1;
    min-width: 130px;
    padding: 15px;
    border-radius: 10px;
    background: #f7f9fc;
}

/* Keterangan kecil dalam kotak detail */
.detail-item small {
    display: block;
    color: #78849a;
    margin-bottom: 7px;
}

/* Nilai atau status dalam kotak detail */
.detail-item strong {
    font-size: 18px;
}

/* 7. FOOTER */

/* Tampilan teks bagian paling bawah halaman */
.footer {
    padding: 22px 10px;
    color: #8791a2;
    text-align: center;
    font-size: 11px;
}

/* 8. RESPONSIVE - TABLET */
/* Mengatur layout ketika lebar layar maksimal 760px */
@media (max-width: 760px) {
    /* Formulir menjadi dua kolom */
    .form-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    /* Statistik menjadi tiga kolom */
    .stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

/* 9. RESPONSIVE - HANDPHONE */
/* Mengatur layout ketika lebar layar maksimal 440px */
@media (max-width: 440px) {
    /* Memperkecil lebar dan jarak pembungkus utama */
    .container {
        width: min(100% - 22px, 1120px);
        margin: 18px auto;
    }

    /* Memperkecil jarak dalam kartu */
    .section {
        padding: 17px;
    }

    /* Formulir menjadi satu kolom */
    .form-grid {
        grid-template-columns: 1fr;
    }

    /* Statistik menjadi dua kolom */
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    /* Memperkecil jarak dalam kotak statistik */
    .stat {
        padding: 14px;
    }

    /* Memperkecil angka statistik */
    .stat-value {
        font-size: 21px;
    }
}








