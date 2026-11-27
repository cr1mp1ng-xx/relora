// Halaman Edit Profil: pratinjau foto, pilihan kota mengikuti provinsi, format nomor telepon
const $ = (id) => document.getElementById(id);

const form = $('form-profil');
const wilayah = form?.dataset.wilayah ? JSON.parse(form.dataset.wilayah) : {};

// Foto profil: klik kamera, pilih foto, langsung tampil sebagai pratinjau
const inputFoto = $('foto');
const preview = $('foto-preview');
const inisial = $('foto-inisial');
const pesanFoto = $('foto-pesan');
let objectUrlAktif = null;

function pesan(teks) {
    pesanFoto.textContent = teks;
    pesanFoto.classList.toggle('hidden', !teks);
}

function bersihkanObjectUrl() {
    if (objectUrlAktif) {
        URL.revokeObjectURL(objectUrlAktif);
        objectUrlAktif = null;
    }
}

$('btn-foto').addEventListener('click', () => inputFoto.click());

inputFoto.addEventListener('change', () => {
    pesan('');
    const file = inputFoto.files[0];
    if (!file) return;

    if (!['image/jpeg', 'image/png'].includes(file.type)) {
        inputFoto.value = '';
        return pesan('Format foto harus JPG atau PNG.');
    }
    if (file.size > 2 * 1024 * 1024) {
        inputFoto.value = '';
        return pesan('Ukuran foto maksimal 2 MB.');
    }

    bersihkanObjectUrl();
    objectUrlAktif = URL.createObjectURL(file);
    preview.src = objectUrlAktif;
    preview.classList.remove('hidden');
    inisial.classList.add('hidden');
});

// Nama: tampilan di kartu kiri ikut berubah saat diketik
const nama = $('name');
nama.addEventListener('input', () => {
    const teks = nama.value.trim();
    $('nama-tampil').textContent = teks || 'Nama Pengguna';
    if (!preview.src || preview.classList.contains('hidden')) {
        inisial.textContent = (teks.charAt(0) || '?').toUpperCase();
    }
});

// Lokasi: pilihan kota mengikuti provinsi yang dipilih
const provinsi = $('provinsi');
const kota = $('kota');

function isiKota(provDipilih, kotaDipilih = '') {
    const daftar = wilayah[provDipilih] || [];
    kota.innerHTML = '';

    daftar.forEach((n) => {
        const opsi = document.createElement('option');
        opsi.value = n;
        opsi.textContent = n;
        if (n === kotaDipilih) {
            opsi.selected = true;
        }
        kota.appendChild(opsi);
    });
}

provinsi.addEventListener('change', () => {
    isiKota(provinsi.value);
    kota.dataset.kotaTerpilih = kota.value;
});

kota.addEventListener('change', () => {
    kota.dataset.kotaTerpilih = kota.value;
});

// Nomor telepon: hanya angka saja, ditulis per 4 digit (0812 3456 7890)
const telepon = $('telepon');
function formatTelepon() {
    const digit = telepon.value.replace(/\D/g, '').slice(0, 14);
    telepon.value = digit.replace(/(.{4})(?=.)/g, '$1 ');
}
telepon.addEventListener('input', formatTelepon);
formatTelepon();

// Simpan: cegah klik ganda, lalu pulihkan saat kembali ke halaman (bfcache)
const tombol = $('btn-simpan');
form.addEventListener('submit', () => {
    tombol.disabled = true;
    tombol.classList.add('opacity-70', 'cursor-not-allowed');
});

addEventListener('pageshow', () => {
    tombol.disabled = false;
    tombol.classList.remove('opacity-70', 'cursor-not-allowed');
    const kotaAwal = kota.dataset.kotaTerpilih || kota.value;
    isiKota(provinsi.value, kotaAwal);
    formatTelepon();
});

addEventListener('pagehide', bersihkanObjectUrl);
