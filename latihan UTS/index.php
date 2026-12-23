<?php
// UTS: session untuk PRG formulir Peminjaman Fasilitas
session_start();
// UTS: daftar jenis fasilitas yang diizinkan
$daftarFasilitas = ['Ruang Kelas', 'Aula', 'Laboratorium Komputer', 'Proyektor'];
// UTS: memproses formulir Peminjaman Fasilitas (POST, validasi, PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'peminjaman') {
// Mengambil dan menormalisasi masukan.
$pjNama = trim((string) ($_POST['pj_nama'] ?? ''));
$pjFasilitas = trim((string) ($_POST['pj_fasilitas'] ?? ''));
$pjTanggal = trim((string) ($_POST['pj_tanggal'] ?? ''));
$pjDurasi = trim((string) ($_POST['pj_durasi'] ?? ''));
$pjKeperluan = trim((string) ($_POST['pj_keperluan'] ?? ''));
// Validasi sisi peladen.
$pjErrors = [];
if (strlen($pjNama) < 3 || strlen($pjNama) > 50) {
$pjErrors[] = 'Nama penanggung jawab harus diisi 3 sampai 50 karakter.';
}
if (!in_array($pjFasilitas, $daftarFasilitas, true)) {
$pjErrors[] = 'Jenis fasilitas tidak valid.';
}
$pjTanggalValid = false;
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $pjTanggal)) {
$bagian = explode('-', $pjTanggal);
$pjTanggalValid = checkdate((int) $bagian[1], (int) $bagian[2], (int) $bagian[0]);
}
if (!$pjTanggalValid) {
$pjErrors[] = 'Tanggal peminjaman tidak valid.';
}
$pjDurasiValid = filter_var($pjDurasi, FILTER_VALIDATE_INT);
if ($pjDurasiValid === false || $pjDurasiValid < 1 || $pjDurasiValid > 12) {
$pjErrors[] = 'Durasi peminjaman harus berupa angka 1 sampai 12 jam.';
}
if ($pjKeperluan === '' || strlen($pjKeperluan) > 300) {
$pjErrors[] = 'Keperluan peminjaman harus diisi dan maksimal 300 karakter.';
}
if (count($pjErrors) > 0) {
// Menyimpan pesan kesalahan dan input lama ke session.
$_SESSION['pinjam_errors'] = $pjErrors;
$_SESSION['pinjam_old'] = [
'pj_nama' => $pjNama,
'pj_fasilitas' => $pjFasilitas,
'pj_tanggal' => $pjTanggal,
'pj_durasi' => $pjDurasi,
'pj_keperluan' => $pjKeperluan
];
} else {
// Menambahkan data yang valid ke daftar peminjaman di session.
$_SESSION['daftar_peminjaman'][] = [
'nama' => $pjNama,
'fasilitas' => $pjFasilitas,
'tanggal' => $pjTanggal,
'durasi' => $pjDurasiValid,
'keperluan' => $pjKeperluan
];
$_SESSION['pinjam_status'] = 'Permohonan peminjaman fasilitas berhasil dikirim.';
}
// PRG: arahkan kembali ke halaman GET.
header('Location: index.php#peminjaman');
exit;
}
// UTS: mengambil pesan sementara dari session (flash message) setelah redirect.
$pjErrors = $_SESSION['pinjam_errors'] ?? [];
$pjStatus = $_SESSION['pinjam_status'] ?? '';
$pjOld = $_SESSION['pinjam_old'] ?? [];
$daftarPeminjaman = $_SESSION['daftar_peminjaman'] ?? [];
unset($_SESSION['pinjam_errors'], $_SESSION['pinjam_status'], $_SESSION['pinjam_old']);
// P7: penggunaan POST
$nama = trim((string) ($_POST['nama'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$semesterForm = trim((string) ($_POST['semester'] ?? ''));
$jenisPesan = trim((string) ($_POST['jenis_pesan'] ?? ''));
$prodi = trim((string) ($_POST['prodi'] ?? ''));
$pesan = trim((string) ($_POST['pesan'] ?? ''));
$tanggal = trim((string) ($_POST['tanggal'] ?? ''));
$minat = $_POST['minat'] ?? [];

$pesanKesalahan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
if (trim($nama ?? '') === '') {
$pesanKesalahan .= 'Nama lengkap wajib diisi. ';
}
if (trim($email) === '') {
$pesanKesalahan .= 'Email wajib diisi. ';
}
if (trim($semesterForm) === '') {
$pesanKesalahan .= 'Semester wajib diisi. ';
}
if (trim($tanggal) === '') {
$pesanKesalahan .= 'Tanggal kunjungan wajib diisi. ';
}
if ($jenisPesan === '') {
$pesanKesalahan .= 'Jenis pesan wajib dipilih. ';
}
if ($prodi === '') {
$pesanKesalahan .= 'Program studi wajib dipilih. ';
}
if (trim($pesan) === '') {
$pesanKesalahan .= 'Pesan wajib diisi. ';
}
if (empty($minat)) {
$pesanKesalahan .= 'Minat wajib dipilih minimal satu. ';
}
if (!in_array($jenisPesan, ['pertanyaan', 'saran'], true)) {
$pesanKesalahan .= 'Jenis pesan tidak valid. ';
}
if (!in_array($prodi, ['SI', 'TI'], true)) {
$pesanKesalahan .= 'Program studi tidak valid. ';
}
$minatDiizinkan = ['HTML', 'CSS'];
if (!is_array($minat)) {
$pesanKesalahan .= 'Format pilihan topik tidak valid. ';
} else {
foreach ($minat as $topik) {
if (!in_array($topik, $minatDiizinkan, true)) {
$pesanKesalahan .= 'Pilihan topik tidak valid. ';
break;
}
}
}
}
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "2611500053";
$namaMahasiswa = "Isma Fitri Indriani";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2611500053";
// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";
// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
$keteranganSemester = "Semester menengah";
} else {
$keteranganSemester = "Semester akhir";
}
$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik
Informatika" : "Lainnya");
// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
case "SI":
$fokusProgramStudi = "Sistem informasi dan proses bisnis";
break;
case "TI":
$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
break;
default:
$fokusProgramStudi = "Belum ditentukan";
}?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profil Mahasiswa</title>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <header>
    <div class="header-top">
      <h1>Profil Mahasiswa</h1>

      <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu"
        aria-expanded="false">
        &#9776;
      </button>
</div>

      <nav>
        <ul id="navMenu">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#peminjaman">Peminjaman Fasilitas</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
      </nav>
  </header>
  
  <main>
    <section id="home">
      <h2>Selamat Datang</h2>
      <p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah
<strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik;
?>.</p>
      <img src="img/foto-profil.jpg" alt="Foto Profil" />
    </section>

    <section id="about">
      <h2>Tentang Saya</h2>
      <article>
        <h3>Profil Singkat</h3>
        <p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
        <p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
        <p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
        <p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan;
?></p>
        <p>Saya Mahasiswa Program Studi Teknik Informatika.</p>

        <h3>Target Belajar</h3>
        <?php
// Perulangan for tanpa array; materi larik dibahas pada P9.
for ($i = 1; $i <= 5; $i++) {
echo "<li>Target belajar ke-" . $i . ": ";
switch ($i) {
case 1:
echo "Memahami sintaks dasar PHP.";
break;
case 2:
echo "Menggunakan variabel dan konstanta.";
break;
case 3:
echo "Menerapkan operator dan percabangan.";
break;
case 4:
echo "Menggunakan perulangan for dan while.";
break;
default:
echo "Belum dipetakan";
break;
}
echo "</li>";
}
?>
<h3>Semester (Perulangan while):</h3>
<ol>
<?php
$nomorSemester = 1;
while ($nomorSemester <= 3) {
echo "<li>Semester " . $nomorSemester . "</li>";
$nomorSemester++; // operator penugasan
}
?>
        <ol>
          <li>Memahami struktur HTML5.</li>
          <li>Menyusun Halaman web Semantik.</li>
          <li>Memvalidasi dokumen HTML.</li>
        </ol>
      </article>
    </section>

    <!-- UTS: section Permohonan Peminjaman Fasilitas Kampus -->
    <section id="peminjaman">
      <h2>Permohonan Peminjaman Fasilitas Kampus</h2>
      <?php if (count($pjErrors) > 0): ?>
<ul class="form-feedback-error">
<?php foreach ($pjErrors as $pjError): ?>
<li><?= htmlspecialchars($pjError, ENT_QUOTES, 'UTF-8') ?></li>
<?php endforeach; ?>
</ul>
<?php elseif ($pjStatus !== ''): ?>
<p class="form-feedback-success"><?= htmlspecialchars($pjStatus, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
      <form id="peminjamanForm" action="index.php#peminjaman" method="post" novalidate>
        <input type="hidden" name="form" value="peminjaman" />
        <div class="form-group">
          <label for="pjNama">Nama Penanggung Jawab</label><br />
          <input class="input-form" type="text" id="pjNama" name="pj_nama" placeholder="Masukkan nama penanggung jawab"
            minlength="3" maxlength="50" value="<?= htmlspecialchars($pjOld['pj_nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
          <label for="pjFasilitas">Jenis Fasilitas</label><br />
          <select class="input-form" id="pjFasilitas" name="pj_fasilitas" required>
            <option value="">-- Pilih Jenis Fasilitas --</option>
            <?php foreach ($daftarFasilitas as $fasilitas): ?>
<option value="<?= htmlspecialchars($fasilitas, ENT_QUOTES, 'UTF-8') ?>"<?= (($pjOld['pj_fasilitas'] ?? '') === $fasilitas) ? ' selected' : '' ?>><?= htmlspecialchars($fasilitas, ENT_QUOTES, 'UTF-8') ?></option>
<?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="pjTanggal">Tanggal Peminjaman</label><br />
          <input class="input-form" type="date" id="pjTanggal" name="pj_tanggal"
            value="<?= htmlspecialchars($pjOld['pj_tanggal'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
          <label for="pjDurasi">Durasi Peminjaman (jam)</label><br />
          <input class="input-form" type="number" id="pjDurasi" name="pj_durasi" min="1" max="12"
            value="<?= htmlspecialchars($pjOld['pj_durasi'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
          <label for="pjKeperluan">Keperluan Peminjaman</label><br />
          <textarea class="input-form" id="pjKeperluan" name="pj_keperluan" maxlength="300"
            placeholder="Tulis keperluan peminjaman" required><?= htmlspecialchars($pjOld['pj_keperluan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>
        <p id="peminjamanFeedback"></p>
      </form>
      <h3>Data Peminjaman yang Diterima</h3>
      <?php if (count($daftarPeminjaman) > 0): ?>
<?php foreach ($daftarPeminjaman as $no => $pinjam): ?>
<article class="item-peminjaman">
<p><strong>Permohonan #<?= $no + 1 ?></strong></p>
<p>Penanggung jawab: <?= htmlspecialchars($pinjam['nama'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Jenis fasilitas: <?= htmlspecialchars($pinjam['fasilitas'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Tanggal peminjaman: <?= htmlspecialchars($pinjam['tanggal'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Durasi: <?= htmlspecialchars((string) $pinjam['durasi'], ENT_QUOTES, 'UTF-8') ?> jam</p>
<p>Keperluan:</p>
<p><?= nl2br(htmlspecialchars($pinjam['keperluan'], ENT_QUOTES, 'UTF-8')) ?></p>
</article>
<?php endforeach; ?>
<?php else: ?>
<p>Belum ada permohonan peminjaman yang diterima.</p>
<?php endif; ?>
    </section>

    <section id="contact">
      <h2>Kontak</h2>
      <?php if ($pesanKesalahan !== ''): ?>
<p class="form-feedback-error">
<?= htmlspecialchars($pesanKesalahan, ENT_QUOTES, 'UTF-8') ?>
</p>
<?php endif; ?>
      <p>
        Kunjungi
        <a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
      </p>
      <form id="contactForm" action="index.php" method="post" novalidate>
        <div class="form-group">
          <label for="nama">Nama Lengkap</label><br />
          <input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3"
            maxlength="50" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label><br />
          <input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
          <label for="semester">Semester</label><br />
          <input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required>
        </div>

        <div class="form-group">
          <label for="tanggal">Tanggal Kunjungan</label><br />
          <input class="input-form" type="date" id="tanggal" name="tanggal" required>
        </div>

        <div class="form-group">
          <p>Jenis Pesan</p>
          <input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required>
          <label for="pertanyaan">Pertanyaan</label>
          <input type="radio" id="saran" name="jenis_pesan" value="saran" />
          <label for="saran">Saran</label>
        </div>

        <div class="form-group">
          <p>Topik yang Diminati</p>
          <input type="checkbox" id="minat-html" name="minat[]" value="HTML" />
          <label for="minat-html">HTML</label>
          <input type="checkbox" id="minat-css" name="minat[]" value="CSS" />
          <label for="minat-css">CSS</label>
        </div>

        <div class="form-group">
          <label for="prodi">Program Studi</label><br />
          <select class="input-form" id="prodi" name="prodi" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="SI">Sistem Informasi</option>
            <option value="TI">Teknik Informatika</option>
          </select>
        </div>

        <div class="form-group">
          <label for="pesan">Pesan</label><br />
          <textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda"
            required></textarea>
        </div>

        <button type="submit">Kirim</button>
        <button type="reset">Batal</button>
        <p id="formFeedback"></p>
      </form>
      <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
<h3>Data yang Diterima Peladen</h3>
<p>Nama:
<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Email:
<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Semester:
<?= htmlspecialchars($semesterForm, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Tanggal kunjungan:
<?= htmlspecialchars($tanggal, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Jenis pesan:
<?= htmlspecialchars($jenisPesan, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Program studi:
<?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') ?>
</p>
<p>Minat:</p>
<?php if (is_array($minat) && count($minat) > 0): ?>
<ul>
<?php foreach ($minat as $topik): ?>
<li>
<?= htmlspecialchars((string) $topik, ENT_QUOTES, 'UTF-8') ?>
</li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<p>Tidak ada minat yang dipilih.</p>
<?php endif; ?>
<p>Pesan:</p>
<p><?= nl2br(htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8')) ?></p>
<?php endif; ?>
    </section>

  <footer>
    <p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
  </footer>
  <script>
    console.log("JavaScript berhasil dijalankan.");
  </script>
  <script src="script.js"></script>
</body>

</html>