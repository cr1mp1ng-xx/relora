// Halaman Edit Profil: pratinjau foto, pilihan kota mengikuti provinsi, format nomor telepon saja untuk bagian ini
const $ = (id) => document.getElementById(id);

const form = $('form-profil');
const wilayah = JSON.parse(form.dataset.wilayah);

// Foto profil: klik kamera, pilih foto, langsung tampil sebagai pratinjau
const inputFoto = $('foto');
const preview = $('foto-preview');
const inisial = $('foto-inisial');
const pesanFoto = $('foto-pesan');

function pesan(teks) {
    pesanFoto.textContent = teks;
    pesanFoto.classList.toggle('hidden', !teks);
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

    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
    inisial.classList.add('hidden');
});

// Nama: tampilan di kartu kiri ikut berubah saat diketik
const nama = $('name');
nama.addEventListener('input', () => {
    const teks = nama.value.trim();
    $('nama-tampil').textContent = teks || 'Nama Pengguna';
    inisial.textContent = (teks.charAt(0) || '?').toUpperCase();
});

// Lokasi: pilihan kota mengikuti provinsi yang di set awal
const provinsi = $('provinsi');
const kota = $('kota');

provinsi.addEventListener('change', () => {
    kota.innerHTML = '';
    (wilayah[provinsi.value] || []).forEach((n) => {
        const opsi = document.createElement('option');
        opsi.value = n;
        opsi.textContent = n;
        kota.appendChild(opsi);
    });
});

// Nomor telepon: hanya angka saja, ditulis per 4 digit (0812 3456 7890)
const telepon = $('telepon');
function formatTelepon() {
    const digit = telepon.value.replace(/\D/g, '').slice(0, 14);
    telepon.value = digit.replace(/(.{4})(?=.)/g, '$1 ');
}
telepon.addEventListener('input', formatTelepon);
formatTelepon();

// Simpan: cegah klik ganda, jadi hanya sekali klik saja
const tombol = $('btn-simpan');
form.addEventListener('submit', () => {
    tombol.disabled = true;
    tombol.classList.add('opacity-70', 'cursor-not-allowed');
});
addEventListener('pageshow', () => {
    tombol.disabled = false;
    tombol.classList.remove('opacity-70', 'cursor-not-allowed');
});