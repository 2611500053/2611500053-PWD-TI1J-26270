## PERTEMUAN-10

1. menyalin artefak pertemuan - 09 ke pertemuan - 10 sebagai baseline
2. Laragon: Apache dan MySQL (8.0.30) berjalan
phpMyAdmin dapat dibuka dan login root berhasil
catatan kendala: MySQL 8.4.3 sempat gagal start, lalu diganti ke versi 8.0.30
3. Saya memeriksa index.php dan menemukan formulir Kontak punya 8 data:
nama (text), email (email), semester (number), tanggal (date),
jenis_pesan (radio), minat[] (checkbox), prodi (select), dan pesan (textarea).
Hasil pengecekan: semua atribut name di kode sudah sesuai
4. Yang disimpan hanya 8 data dari formulir Kontak: nama, email, semester,
tanggal, jenis_pesan, minat, prodi, dan pesan. Data profil (NIM, nama
mahasiswa, program studi di bagian profil) tidak disimpan karena bukan
bagian dari formulir.
Hasil pengecekan: di formulir Kontak tidak ada input untuk data profil.
5. Checkbox minat memakai name="minat[]" dengan nilai HTML dan CSS, jadi pilihannya
bisa lebih dari satu. Karena tabelnya cuma satu, pilihan itu disimpan di satu
kolom minat sebagai teks dipisah koma, contohnya "HTML, CSS".
Hasil pengecekan: kedua checkbox sudah sesuai.
6. Hasil pengecekan: penulisan nama sudah sesuai pola.
7. Hasil pengecekan: nama kolom sudah sama dengan atribut name di formulir, dan
ukuran tipe datanya sesuai batas input (nama 50 karakter, pesan 300 karakter).
8. Hasil pengecekan: id sudah ada di rancangan dengan tipe INT, PRIMARY KEY,
dan AUTO_INCREMENT.
9. Hasil pengecekan: semua data formulir P9 sudah terwakili dan hanya id yang jadi kunci utama
10. Di phpMyAdmin saya buka menu Databases, mengisi nama db_pwd_2611500053 dengan
collation bawaan, lalu klik Create.
Hasil pengecekan: basis data db_pwd_2611500053 muncul di daftar database.
11. Saya memilih database db_pwd_2611500053, mengisi nama tabel tbl_kontak_2611500053
dengan jumlah kolom 9, lalu klik Create.
Hasil pengecekan: formulir pembuatan tabel muncul dengan nama tabel yang benar
dan 9 baris kolom.
12. Saya mengisi 9 kolom sesuai rancangan: id (INT, PRIMARY, A_I dicentang), lalu
nama, email, semester, tanggal, jenis_pesan, minat, prodi, dan pesan dengan
tipe dan panjang sesuai rancangan D.4. Setelah itu klik Save.
Hasil pengecekan: tabel berhasil dibuat dengan 9 kolom, dan id berstatus
PRIMARY KEY dengan AUTO_INCREMENT
12. Hasil pengecekan: nama database, nama tabel, dan 9 kolom di perintah SQL
sama dengan yang saya buat.
13. Saya memeriksa tabel lewat tab Structure dan perintah DESCRIBE. Hasilnya ada
9 kolom, tipe dan panjangnya sesuai rancangan, dan id berstatus PRIMARY KEY
dengan AUTO_INCREMENT.
Hasil pengecekan: struktur tabel sesuai rancangan, tidak ada yang perlu diperbaiki.
14. Data yang dimasukkan: nama Isma Fitri Indriani, email 2611500053@mahasiswa.atmaluhur.ac.id, semester 1,
tanggal 2026-12-13, jenis_pesan saran, minat "HTML, CSS", prodi TI, dan pesan
"bismillah ipk 4"
Hasil pengecekan: data berhasil masuk tanpa error dan id terbentuk otomatis
15. Hasil pengecekan: nama tabel, daftar kolom, dan jumlah nilainya sesuai, dan
perintahnya berhasil dijalankan (1 row inserted).
16. Hasil pengecekan: nama tabel, daftar kolom, dan jumlah nilainya sesuai, dan
perintahnya berhasil dijalankan
17. Hasil pengecekan: database yang dipilih benar, metodenya Quick, dan formatnya SQL.
18. Saya mengekspor database db_pwd_2611500053 dengan metode Quick dan format SQL,
lalu memindahkan file hasilnya, db_pwd_2611500053.sql, ke folder pertemuan-10.
Hasil pengecekan: file db_pwd_2611500053.sql berhasil diunduh dan sudah ada
di folder pertemuan-10.
19. Saya membuka db_pwd_2611500053.sql di VS Code. Di dalamnya ada CREATE TABLE untuk
tbl_kontak_2611500053 dengan 9 kolom, dan INSERT INTO yang berisi data awal.

Hasil pengecekan: nama tabel, kolom, dan data di file sama dengan yang saya
buat di phpMyAdmin.