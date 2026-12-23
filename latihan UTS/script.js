const navToggle = document.getElementById("navToggle");
const navMenu = document.getElementById("navMenu");
navToggle.addEventListener("click", () => {
const isOpen = navMenu.classList.toggle("nav-open");
navToggle.setAttribute("aria-expanded", isOpen);
if (isOpen) {
navToggle.setAttribute("aria-label", "Tutup navigasi");
} else {
navToggle.setAttribute("aria-label", "Buka navigasi");
}});
const contactForm = document.getElementById("contactForm");
const formFeedback = document.getElementById("formFeedback");
const namaInput = document.getElementById("nama");
const emailInput = document.getElementById("email");
const semesterInput = document.getElementById("semester");
const tanggalInput = document.getElementById("tanggal");
const prodiInput = document.getElementById("prodi");
const pesanInput = document.getElementById("pesan");
contactForm.addEventListener("submit", (event) => {
event.preventDefault();formFeedback.className = "form-feedback-error";
const nama = namaInput.value.trim();
if (nama.length < 3 || nama.length > 50) {
formFeedback.textContent = "Nama lengkap harus diisi";
return;
}
const email = emailInput.value.trim();
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if (!emailPattern.test(email)) {
    formFeedback.textContent = "Masukkan Email anda";
    return;
}
const semester = Number(semesterInput.value);

if (semesterInput.value === "" || semester < 1 || semester > 14) {
    formFeedback.textContent =
        "Semester harus diisi dengan angka 1 sampai 14";
    return;
}
const tanggal = tanggalInput.value;

if (tanggal === "") {
    formFeedback.textContent = "Tanggal Kunjungan.";
    return;
}
const topikDipilih = document.querySelectorAll('input[name="minat"]:checked, input[name="minat[]"]:checked');

if (topikDipilih.length === 0) {
    formFeedback.textContent =
        "Pilih topik yang diminati.";
    return;
}
const prodi = prodiInput.value;

if (prodi === "") {
    formFeedback.textContent = "Pilih program studi.";
    return;
}
const pesan = pesanInput.value.trim();

if (pesan.length === 0) {
    formFeedback.textContent = "Pesan wajid diisi.";
    return;
}
if (pesan.length > 300) {
    formFeedback.textContent = "Pesan maksimal 300 karakter.";
    return;
}
formFeedback.textContent = "Form berhasil divalidasi.";
formFeedback.className = "form-feedback-success";
});
contactForm.addEventListener("reset", () => {
    formFeedback.textContent = "";
});
contactForm.addEventListener("input", () => {
formFeedback.textContent = "";
});
formFeedback.textContent = "Form berhasil divalidasi.";
formFeedback.className = "form-feedback-success";
// UTS: validasi JavaScript formulir Peminjaman Fasilitas
const peminjamanForm = document.getElementById("peminjamanForm");
const peminjamanFeedback = document.getElementById("peminjamanFeedback");
peminjamanForm.addEventListener("submit", (event) => {
event.preventDefault();
peminjamanFeedback.className = "form-feedback-error";
const pjNama = document.getElementById("pjNama").value.trim();
if (pjNama.length < 3 || pjNama.length > 50) {
peminjamanFeedback.textContent = "Nama penanggung jawab harus diisi 3 sampai 50 karakter.";
return;
}
const pjFasilitas = document.getElementById("pjFasilitas").value;
if (pjFasilitas === "") {
peminjamanFeedback.textContent = "Pilih jenis fasilitas.";
return;
}
const pjTanggal = document.getElementById("pjTanggal").value;
if (pjTanggal === "") {
peminjamanFeedback.textContent = "Tanggal peminjaman wajib diisi.";
return;
}
const pjDurasiTeks = document.getElementById("pjDurasi").value;
const pjDurasi = Number(pjDurasiTeks);
if (pjDurasiTeks === "" || !Number.isInteger(pjDurasi) || pjDurasi < 1 || pjDurasi > 12) {
peminjamanFeedback.textContent = "Durasi peminjaman harus berupa angka 1 sampai 12 jam.";
return;
}
const pjKeperluan = document.getElementById("pjKeperluan").value.trim();
if (pjKeperluan.length === 0) {
peminjamanFeedback.textContent = "Keperluan peminjaman wajib diisi.";
return;
}
if (pjKeperluan.length > 300) {
peminjamanFeedback.textContent = "Keperluan peminjaman maksimal 300 karakter.";
return;
}
peminjamanFeedback.textContent = "Form berhasil divalidasi.";
peminjamanFeedback.className = "form-feedback-success";
peminjamanForm.submit();
});
peminjamanForm.addEventListener("reset", () => {
peminjamanFeedback.textContent = "";
});
peminjamanForm.addEventListener("input", () => {
peminjamanFeedback.textContent = "";
});
