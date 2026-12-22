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
| D.2 | Atribut `onsubmit="return false;"` pada formulir edit dihapus | (isi) |
| D.3 | Input hidden `aksi` (`tambah`/`update`) dan `id` (hanya mode edit + record ditemukan) | (isi) |
| D.4 | Tombol edit: **Simpan Perubahan** + tautan **Batal**; tombol tambah: Kirim + Batal | (isi) |
| E.1 | Pemeriksaan `$_SERVER["REQUEST_METHOD"] === "POST"` tetap dipakai | (isi) |
| E.2 | `$aksiForm` hanya boleh `tambah` atau `update`; selain itu ditolak (session, redirect, exit) | (isi) |
| E.3 | `$idUpdate` divalidasi `FILTER_VALIDATE_INT` min 1 untuk aksi `update` | (isi) |
| F.1-F.2 | Checkbox minat dibatasi HTML/CSS, `array_values(array_unique(...))` | (isi) |
| F.3-F.5 | Validasi server tetap; kesalahan disimpan ke `form_errors` dan `old_input` | (isi) |
| G.1 | `SELECT id FROM tbl_kontak_2611500053 WHERE id = ?` memeriksa record ada | (isi) |
| G.2-G.6 | `UPDATE ... WHERE id = ?`, `mysqli_prepare`, bind `"ssisssssi"`, execute, tangani gagal | (isi) |
| H.2-H.3 | PRG: gagal UPDATE kembali ke `index.php?id={id}#contact`, selain itu `index.php#contact` | (isi) |
| H.5 | `$blokirForm` diambil dari session lalu dihapus | (isi) |
| I.2-I.3 | `$hasOldInput`; `$nilaiForm`/`$minatForm` memakai old input jika ada, selain itu data DB | (isi) |
| J.3 | Formulir hanya tampil jika `!$blokirForm` | (isi) |

Kode CREATE dan READ dari P13 tetap dipertahankan (cabang `else` untuk CREATE).

## Skenario pengujian (isi setelah dicek)

| No | Skenario | Yang diharapkan | Hasil pengecekan |
|---|---|---|---|
| 1 | Klik Edit pada data | Formulir terisi, ada hidden `aksi=update` dan `id`, tombol Simpan Perubahan + Batal | (isi) |
| 2 | Ubah data valid lalu simpan | Pesan "Perubahan data berhasil disimpan.", data baru tampil di daftar | (isi) |
| 3 | Semester diisi 0 lalu simpan | Pesan kesalahan, kembali ke `?id=...`, semua nilai masukan tetap (radio, checkbox, select) | (isi) |
| 4 | `index.php?id=9999` | Pesan data tidak ditemukan, tombol Simpan Perubahan tidak ada | (isi) |
| 5 | Kirim `id` tidak valid (ubah hidden id lewat DevTools menjadi `abc`) | Pesan "ID data tidak valid...", formulir tidak tampil | (isi) |
| 6 | Kirim `aksi` selain tambah/update (ubah lewat DevTools) | Pesan "Aksi formulir tidak valid...", formulir tidak tampil | (isi) |
| 7 | Muat ulang halaman setelah simpan | Tidak ada kirim ulang POST (PRG) | (isi) |
| 8 | Tambah data lewat formulir tambah | Hidden `aksi=tambah`, CREATE tetap berjalan | (isi) |

Pengujian J.3 (tes sementara `$blokirForm = true;`): baris sementara itu harus dihapus lagi
dan tidak boleh ada di kode akhir.

Kendala: (isi jika ada)

## Berkas SQL

Setelah pengujian, ekspor ulang `db_pwd_2611500053` dari phpMyAdmin ke
`db_pwd_2611500053.sql` (struktur dan data terbaru). Berkas di folder ini masih salinan P13.
