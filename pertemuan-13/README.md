# Pertemuan 13 - CRUD UPDATE I: Pemilihan Data dan Formulir Edit

Mata kuliah: Pemrograman Web Dasar (IS205) - Kelas TI1J
NIM: 2611500053

Folder ini dibuat dari hasil pertemuan-12 (CREATE + READ). Pada P13 ditambahkan
pemilihan data untuk edit dan pengisian awal (prefill) formulir edit.
Penyimpanan perubahan (UPDATE) belum dikerjakan; itu bagian P14.

Catatan: kolom "Hasil pengecekan" diisi setelah benar-benar dicek di localhost.

## Perubahan dari P12

- Tautan **Edit** ditambahkan pada setiap data di daftar READ.
- ID dari URL (`$_GET["id"]`) diterima dan divalidasi sebagai bilangan bulat >= 1.
- Satu data diambil dengan `SELECT ... WHERE id = ?` memakai MySQLi prepared statement.
- Kondisi ID tidak valid, data tidak ditemukan, dan kueri gagal ditangani dengan pesan.
- Formulir diisi otomatis dari data lama (teks, radio, checkbox, select, textarea).
- Pengiriman formulir pada mode edit dinonaktifkan (`onsubmit="return false;"`).
- Perbaikan: kueri INSERT pada P12 masih memakai nama tabel `tbl_kontak_nim`, sekarang `tbl_kontak_2611500053`.

## Cara kerja singkat

1. Halaman menampilkan daftar data. Tiap data punya tautan Edit: `index.php?id=<id>#contact`.
2. Jika ada `id` di URL, PHP memeriksa apakah id itu bilangan bulat positif.
3. Jika valid, PHP mengambil satu data dari tabel. Jika ada, nilainya mengisi formulir.
4. Jika tidak valid atau tidak ditemukan, muncul pesan dan formulir dibiarkan kosong.
5. Semua nilai yang ditampilkan memakai `htmlspecialchars()` (lewat fungsi `bersihkan()`).

## Pengujian

| No | Skenario | URL | Hasil yang diharapkan | Hasil pengecekan |
|----|----------|-----|-----------------------|------------------|
| 1 | Tautan Edit muncul | `index.php` | Setiap data punya tautan Edit | Setiap data di daftar punya tautan Edit |
| 2 | ID valid | `index.php?id=1` | Formulir terisi data ID 1, pesan "Data berhasil ditemukan." | Formulir terisi data ID 1 dan muncul pesan "Data berhasil ditemukan." |
| 3 | Checkbox minat | `index.php?id=1` | HTML dan CSS tercentang sesuai data | Checkbox HTML dan CSS tercentang sesuai data di database. |
| 4 | ID tidak ada | `index.php?id=9999` | Pesan "Data dengan ID tersebut tidak ditemukan." | Muncul pesan "Data dengan ID tersebut tidak ditemukan." |
| 5 | ID bukan angka | `index.php?id=abc` | Pesan "ID data tidak valid." | Muncul pesan "ID data tidak valid." |
| 6 | ID nol/negatif | `index.php?id=0` | Pesan "ID data tidak valid." | Formulir edit tidak terkirim, dan tombol Kirim tidak ada. |
| 7 | Kirim formulir edit | klik di mode edit | Tidak ada pengiriman, tombol Kirim tidak ada | (isi setelah dicek) |
| 8 | Mode tambah (P12) | `index.php` | Tambah data tetap berjalan | Data baru masuk lewat formulir tambah seperti biasa. |

## Berkas SQL

Setelah pengujian selesai, ekspor ulang basis data `db_pwd_2611500053` dari phpMyAdmin
ke berkas `db_pwd_2611500053.sql` (berkas SQL di folder ini masih salinan dari P12).
