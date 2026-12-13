## pertemuan-11

1. menyalin artefak pertemuan-10 ke pertemuan-11 sebagai baseline
2. Hasil pengecekan: aplikasi P11 bisa dibuka di localhost/pwd/.../pertemuan-11.
3. Hasil pengecekan: database dan tabel tersedia, 9 kolom sesuai, dan data
kontak tampil di Browse.
4. menambahkan berkas koneksi.php ke pertemuan 11
5. Hasil pengecekan: keempat parameter sudah benar dan nama database sama dengan
yang dibuat di P10.
6. Hasil pengecekan: pemanggilan mysqli_report ditulis setelah parameter koneksi
dan nama fungsinya sudah benar
7. Hasil pengecekan: urutan kode sudah sesuai (parameter, mysqli_report, mysqli_connect, lalu if).
8. Hasil pengecekan: di browser muncul tulisan "Koneksi ke basis data berhasil.
9. Hasil pengecekan: pesan gagal muncul sesuai kode, dan setelah database dikembalikan
pesan itu tidak muncul lagi
10. Hasil pengecekan: kedua berkas dimuat dengan require_once dan tidak ada salah
ketik pada nama berkas.
11. Hasil pengecekan: index.php memuat koneksi.php di bagian atas, dan pengecekan
kegagalan koneksi tetap ada di koneksi.php.
12. Hasil pengecekan: halaman utama tampil tanpa pesan "Koneksi ke basis data gagal.
13. Hasil pengecekan: nama tabel sudah sesuai dengan yang ada di phpMyAdmin.
14. Hasil pengecekan: mysqli_query memakai $koneksi dari koneksi.php dan $sql
yang sudah ditentukan sebelumnya.
15. Hasil pengecekan: pesan gagal muncul saat tabel salah, dan halaman normal lagi
setelah nama tabel dikembalikan.
16. Hasil pengecekan: kodenya sudah ditulis setelah pengecekan kueri
17. Hasil pengecekan: larik $dataKontak berisi [isi jumlah barisnya] data, dan tiap
baris punya 9 kunci sesuai nama kolom tabel.