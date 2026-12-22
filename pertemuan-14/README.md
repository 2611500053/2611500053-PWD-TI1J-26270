# Pertemuan 14 - CRUD UPDATE II: Validasi dan Penyimpanan Perubahan Data

Mata kuliah: Pemrograman Web Dasar (IS205) - Kelas TI1J
NIM: 2611500053

Folder ini dikembangkan dari salinan pertemuan-13 (CREATE, READ, pemilihan data edit).
Pada P14 ditambahkan penyimpanan perubahan (UPDATE) pada satu tabel `tbl_kontak_2611500053`.
DELETE dan data lebih dari satu tabel belum termasuk (batas P14).

Catatan: bagian "Hasil pengecekan" diisi setelah benar-benar dicek di localhost.

## Ringkasan perubahan di `index.php` (penanda `P14`)

| Bagian modul | Perubahan | Hasil pengecekan |
|---|---|---|
| D.2 | Atribut `onsubmit="return false;"` pada formulir edit dihapus | Kode yang membuat formulir edit tidak bisa dikirim dihapus. |
| D.3 | Input hidden `aksi` (`tambah`/`update`) dan `id` (hanya mode edit + record ditemukan) | Input tersembunyi aksi dan id ada di dalam formulir. |
| D.4 | Tombol edit: **Simpan Perubahan** + tautan **Batal**; tombol tambah: Kirim + Batal | Mode edit punya tombol Simpan Perubahan dan Batal, mode tambah tetap Kirim dan Batal. |
| E.1 | Pemeriksaan `$_SERVER["REQUEST_METHOD"] === "POST"` tetap dipakai | Pengecekan POST masih ada dan letaknya paling awal. |
| E.2 | `$aksiForm` hanya boleh `tambah` atau `update`; selain itu ditolak (session, redirect, exit) | Kalau aksinya bukan tambah atau update, proses langsung dihentikan. |
| E.3 | `$idUpdate` divalidasi `FILTER_VALIDATE_INT` min 1 untuk aksi `update` | ID dicek harus angka bulat minimal 1 sebelum dipakai untuk update. |
| F.1-F.2 | Checkbox minat dibatasi HTML/CSS, `array_values(array_unique(...))` | Pilihan minat hanya boleh HTML dan CSS, dan tidak ada yang dobel. |
| F.3-F.5 | Validasi server tetap; kesalahan disimpan ke `form_errors` dan `old_input` | Kalau ada isian yang salah, pesan error dan isian lama disimpan supaya bisa tampil lagi. |
| G.1 | `SELECT id FROM tbl_kontak_2611500053 WHERE id = ?` memeriksa record ada | Sebelum update, dicek dulu bahwa datanya benar-benar ada. |
| G.2-G.6 | `UPDATE ... WHERE id = ?`, `mysqli_prepare`, bind `"ssisssssi"`, execute, tangani gagal | Update memakai prepared statement, dan kalau gagal ada pesan errornya. |
| H.2-H.3 | PRG: gagal UPDATE kembali ke `index.php?id={id}#contact`, selain itu `index.php#contact` | Kalau update gagal, kembali ke halaman edit yang sama. Kalau berhasil, kembali ke halaman utama. |
| H.5 | `$blokirForm` diambil dari session lalu dihapus | Status blokir formulir diambil dari session lalu dihapus supaya tidak muncul terus. |
| I.2-I.3 | `$hasOldInput`; `$nilaiForm`/`$minatForm` memakai old input jika ada, selain itu data DB | Kalau ada isian lama dari error, itu yang ditampilkan. Kalau tidak, data dari database. |
| J.3 | Formulir hanya tampil jika `!$blokirForm` | Formulir disembunyikan kalau statusnya diblokir. |

Kode CREATE dan READ dari P13 tetap dipertahankan (cabang `else` untuk CREATE).

## Skenario pengujian (isi setelah dicek)

| No | Skenario | Yang diharapkan | Hasil pengecekan |
|---|---|---|---|
| 1 | Klik Edit pada data | Formulir terisi, ada hidden `aksi=update` dan `id`, tombol Simpan Perubahan + Batal | Formulir terisi data lama dan ada tombol Simpan Perubahan. |
| 2 | Ubah data valid lalu simpan | Pesan "Perubahan data berhasil disimpan.", data baru tampil di daftar | Muncul pesan data tersimpan dan daftar ikut berubah. |
| 3 | Semester diisi 0 lalu simpan | Pesan kesalahan, kembali ke `?id=...`, semua nilai masukan tetap (radio, checkbox, select) | Muncul pesan semester harus 1 sampai 14, isian lain tidak hilang. |
| 4 | `index.php?id=9999` | Pesan data tidak ditemukan, tombol Simpan Perubahan tidak ada | Muncul pesan data tidak ditemukan dan tombol Simpan tidak ada. |
| 5 | Kirim `id` tidak valid (ubah hidden id lewat DevTools menjadi `abc`) | Pesan "ID data tidak valid...", formulir tidak tampil | muncul pesan id tidak valid |
| 6 | Muat ulang halaman setelah simpan | Tidak ada kirim ulang POST (PRG) | Saat halaman di-refresh, data tidak terkirim dua kali. |
| 7 | Tambah data lewat formulir tambah | Hidden `aksi=tambah`, CREATE tetap berjalan | Data baru masuk lewat formulir tambah. |

Pengujian J.3 (tes sementara `$blokirForm = true;`): baris sementara itu harus dihapus lagi
dan tidak boleh ada di kode akhir.


## Berkas SQL

Setelah pengujian, ekspor ulang `db_pwd_2611500053` dari phpMyAdmin ke
`db_pwd_2611500053.sql` (struktur dan data terbaru). Berkas di folder ini masih salinan P13.
