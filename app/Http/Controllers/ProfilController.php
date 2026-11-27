<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use App\Models\Produk;
use App\Models\User;
use App\Support\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    // Halaman Profil
    public function index()
    {
        $user = User::findOrFail(Auth::id()); // nama, email, bio, lokasi, foto dari akun yang login

        $milik = Produk::where('user_id', Auth::id());

        // pesan penjual yang belum dibaca (badge di menu Chat)
        $chatBaru = Pesan::where('pengirim', 'penjual')
            ->whereNull('dibaca_at')
            ->whereHas('percakapan', fn($q) => $q->where('pembeli_id', Auth::id()))
            ->count();

        // bio dipecah per baris
        $bio = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $user->bio))));
        if (! $bio) {
            $bio = ['Belum ada bio. Klik Edit Profile untuk menambahkannya.'];
        }

        return view('profil', [
            'user'         => $user,
            'area'         => 'Malang, Jawa Timur',
            'terjual'      => (clone $milik)->where('status', 'terjual')->count(),
            'areaCod'      => $user->kota ?: 'Belum diatur',
            'bio'          => $bio,
            'jumlahBarang' => (clone $milik)->where('status', '!=', 'arsip')->count(),
            'chatBaru'     => $chatBaru,
        ]);
    }

    // Halaman Edit Profil
    public function edit()
    {
        return view('profil-edit', [
            'user'    => User::findOrFail(Auth::id()),
            'wilayah' => Wilayah::daftar(),
            'area'    => 'Malang, Jawa Timur',
        ]);
    }

    // Simpan perubahan profil
    public function update(Request $request)
    {
        // kolom profil harus sudah ada di tabel users pada database yang dipakai aplikasi
        if (! Schema::hasColumns('users', ['telepon', 'provinsi', 'kota', 'bio', 'foto_profil'])) {
            return back()->withInput()->withErrors([
                'name' => 'Kolom profil belum ada di tabel users. Jalankan Langkah 1 (migration atau file SQL) di database yang dipakai aplikasi, lalu coba lagi.',
            ]);
        }

        $user = User::findOrFail(Auth::id());
        $wilayah = Wilayah::daftar();

        // nomor telepon boleh ditulis 0812 3456 7890, spasi dan tanda lain dibuang dulu
        $telepon = $request->input('telepon');
        $request->merge(['telepon' => is_scalar($telepon) ? preg_replace('/\D/', '', (string) $telepon) : '']);

        $data = $request->validate([
            'name'     => ['required', 'string', 'min:3', 'max:50'],
            'telepon'  => ['nullable', 'regex:/^(0|62)8[0-9]{7,12}$/'],
            'provinsi' => ['required', Rule::in(array_keys($wilayah))],
            'kota'     => ['required', 'string', 'max:100'],
            'bio'      => ['nullable', 'string', 'max:200'],
            'foto'     => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'name.required'     => 'Nama pengguna wajib diisi.',
            'name.min'          => 'Nama pengguna minimal 3 karakter.',
            'name.max'          => 'Nama pengguna maksimal 50 karakter.',
            'telepon.regex'     => 'Nomor telepon tidak valid. Contoh: 0812 3456 7890.',
            'provinsi.required' => 'Pilih provinsi.',
            'provinsi.in'       => 'Provinsi tidak valid.',
            'kota.required'     => 'Pilih kota.',
            'bio.max'           => 'Bio maksimal 200 karakter.',
            'foto.image'        => 'File harus berupa gambar.',
            'foto.mimes'        => 'Format foto harus JPG atau PNG.',
            'foto.max'          => 'Ukuran foto maksimal 2 MB.',
        ]);

        // kota harus termasuk provinsi yang dipilih
        if (! in_array($data['kota'], $wilayah[$data['provinsi']], true)) {
            return back()->withInput()->withErrors(['kota' => 'Kota tidak sesuai dengan provinsi yang dipilih.']);
        }

        // foto profil baru disimpan di public/uploads/profil, foto lama dihapus
        $foto = $user->foto_profil;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                $ext = $file->getMimeType() === 'image/png' ? 'png' : 'jpg';
            }

            $nama = Str::random(24) . '.' . $ext;
            $file->move(public_path('uploads/profil'), $nama);

            if ($foto && str_starts_with($foto, 'uploads/profil/')) {
                File::delete(public_path($foto));
            }
            $foto = 'uploads/profil/' . $nama;
        }

        $user->forceFill([
            'name'        => $data['name'],
            'telepon'     => $data['telepon'] ?: null,
            'provinsi'    => $data['provinsi'],
            'kota'        => $data['kota'],
            'bio'         => $data['bio'] ?? null,
            'foto_profil' => $foto,
        ])->save();

        return redirect()->route('profil')->with('status', 'Profil berhasil diperbarui.');
    }
}
