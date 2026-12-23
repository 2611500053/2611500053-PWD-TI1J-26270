# PWD - Pertemuan 15 (DELETE melalui POST dan Integrasi CRUD)

## Identitas Pengembangan
- Mata kuliah: Pemrograman Web Dasar (IS205)
- Kelas / NIM: TI1J / 2611500053
- Pertemuan: 15
- Topik: CRUD - DELETE melalui POST dan Persiapan UAS
- Direktori pengembangan: `pertemuan-15/`
- Baseline: Kode final P14

## Ruang Lingkup P15
Pengembangan P15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada tabel
`tbl_kontak_2611500053` serta mengintegrasikan operasi CRUD.

1. Penambahan formulir Delete pada halaman READ.
2. Pengiriman permintaan penghapusan menggunakan metode POST setelah konfirmasi pengguna.
3. Pemeriksaan metode HTTP dan validasi *primary key*.
4. Eksekusi DELETE menggunakan MySQLi *Prepared Statement* dengan kondisi WHERE berdasarkan *primary key*.
5. Penerapan PRG dan *flash message* berbasis session.
6. Integrasi dan pengujian CREATE, READ, UPDATE, dan DELETE pada satu tabel.
7. Identifikasi dan perbaikan galat serta pembaruan dokumentasi.
8. Pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan. Pengelolaan data lebih dari satu tabel tidak termasuk dalam P15.

Catatan: bagian yang berisi pilihan seperti Berhasil diisi setelah benar-benar dicek di localhost.

## Catatan Tahapan Pengembangan

### Tahap A - Pendahuluan
- Posisi P15: Melanjutkan aplikasi P14 dengan menambahkan operasi DELETE dan mengintegrasikan CRUD.
- Fokus pengembangan: Penghapusan data melalui POST dan integrasi CRUD pada satu tabel.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

### B.1 Pemeriksaan Artefak P14
- Direktori sumber: `pertemuan-14/`
- Status aplikasi: Dapat dijalankan
- Fitur READ: Data berhasil ditampilkan
- Fitur CREATE: Berhasil
- Fitur UPDATE: Berhasil
- Fitur DELETE: Belum tersedia pada baseline P14.

**Status pemeriksaan:** Berhasil
**Catatan kendala:** tidak ada galat

### B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
**Lokasi direktori proyek:** `C:\laragon\www\pwd\2611500053-PWD-TI1J-26270\pertemuan-15\`

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `koneksi.php`:Tersedia 
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `db_pwd_2611500053.sql`: Tersedia
- Direktori `img/` dan `foto-profil.jpg`: Tersedia
- Apache: [Berjalan]
- MySQL: [Berjalan]

**Alamat aplikasi P15:** `http://localhost/pwd/2611500053-PWD-TI1J-26270/pertemuan-15/`

- Halaman utama: Dapat diakses
- Tampilan profil dan navigasi: [Sesuai]
- Penyajian data kontak: [Berhasil ditampilkan]


### B.3 Pemeriksaan Basis Data dan Tabel Kontak
- Nama basis data: `db_pwd_2611500053`
- Nama tabel: `tbl_kontak_2611500053`
- Atribut primary key: `id` (tipe `INT`)
- `AUTO_INCREMENT`
- Record yang tersedia untuk pengujian
- Basis data tersedia
- Tabel kontak tersedia
- Struktur atribut sesuai


### Tahap C - Memahami Konsep dan Alur Operasi DELETE
- Operasi: DELETE berdasarkan primary key (`id`).
- Metode pengiriman: POST setelah konfirmasi pengguna.
- Pemrosesan: Validasi primary key dan MySQLi Prepared Statement.
- Penanganan hasil: PRG dan flash message berbasis session.
- Tujuan penghapusan: Satu record pada tabel `tbl_kontak_2611500053`.
- Perubahan kode: Belum dilakukan pada tahap ini.
- Status: Alur operasi DELETE telah dipahami.

### D.1 Menambahkan Aksi DELETE
- Berkas: `index.php`
- Lokasi: Pemeriksaan daftar aksi formulir POST.
- Aksi yang diizinkan: `tambah`, `update`, dan `hapus`.
- Status: Kode telah ditambahkan.

### D.2 Validasi Primary Key DELETE
- Berkas: `index.php`
- Variabel: `$idInput` dan `$idHapus`.
- Validasi: `FILTER_VALIDATE_INT` dengan minimum `1`.
- Status: Kode validasi telah ditambahkan.
- Pengujian fungsional: Dilakukan pada tahap G.

### E. Menjalankan Operasi DELETE
- Berkas: `index.php`
- Kueri: `DELETE FROM tbl_kontak_2611500053 WHERE id = ?`
- Pemrosesan: MySQLi Prepared Statement.
- Parameter: `$idHapus` dengan tipe integer (`i`).
- Pemeriksaan hasil: `mysqli_stmt_affected_rows()`.
- Penanganan hasil: Pesan keberhasilan atau kesalahan melalui session.
- Penutupan statement: `mysqli_stmt_close()`.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Kode DELETE telah ditambahkan.

### F. Menerapkan PRG dan Flash Message
- Pengalihan: `index.php#contact` setelah pemrosesan DELETE.
- Pola: Post-Redirect-Get (PRG).
- Pesan: Keberhasilan dan kesalahan melalui session.
- Penampilan pesan: Menggunakan mekanisme flash message P14.
- Pengujian fungsional: Dilakukan pada tahap G.
- Status: Pemeriksaan kode selesai.

### G. Menambahkan Formulir DELETE
- Berkas: `index.php` dan `style.css`.
- Formulir: POST dengan nilai `aksi` dan `id`.
- Konfirmasi: JavaScript `confirm()`.
- Tampilan: Tombol Edit dan Delete pada setiap record.
- Pengujian pembatalan penghapusan (pilih Cancel, data tetap ada): [Berhasil]
- Pengujian penghapusan dan pesan "Data berhasil dihapus.": [Berhasil]
- Record yang dihapus tidak tampil lagi di daftar: [Berhasil]
- Setelah halaman dimuat ulang, record tetap tidak muncul: [Berhasil]
- Validasi primary key (ubah hidden `id` lewat DevTools menjadi `abc`): [id tdak valid]
- Status: [Selesai]

### H. Persiapan UAS
- Ruang lingkup: Pengembangan aplikasi CRUD satu tabel.
- Materi: HTML, CSS, PHP, MySQLi, validasi, session, PRG, dan Git/GitHub.
- Durasi UAS: 100 menit.
- Lingkungan pengerjaan: Laragon dan localhost.
- Pengumpulan: Repositori GitHub dan LMS.

## Basis Data
Setelah pengujian selesai, ekspor ulang `db_pwd_2611500053` dari phpMyAdmin ke
`db_pwd_2611500053.sql` (struktur dan data terbaru P15). Berkas di folder ini masih salinan P14.
