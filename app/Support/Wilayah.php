<?php

namespace App\Support;

class Wilayah
{
    public static function daftar(): array
    {
        return [
            'Jawa Timur' => [
                'Surabaya', 'Malang', 'Batu', 'Sidoarjo', 'Gresik', 'Kediri', 'Blitar', 'Madiun', 'Mojokerto',
                'Pasuruan', 'Probolinggo', 'Jember', 'Banyuwangi', 'Lumajang', 'Bojonegoro', 'Tuban', 'Lamongan',
                'Jombang', 'Nganjuk', 'Ngawi', 'Magetan', 'Ponorogo', 'Pacitan', 'Trenggalek', 'Tulungagung',
                'Bangkalan', 'Sampang', 'Pamekasan', 'Sumenep', 'Situbondo', 'Bondowoso',
            ],
            'Jawa Tengah' => [
                'Semarang', 'Surakarta', 'Magelang', 'Salatiga', 'Pekalongan', 'Tegal', 'Purwokerto', 'Kudus', 'Klaten', 'Cilacap',
            ],
            'Jawa Barat' => [
                'Bandung', 'Bogor', 'Depok', 'Bekasi', 'Cimahi', 'Cirebon', 'Sukabumi', 'Tasikmalaya', 'Karawang',
            ],
            'DKI Jakarta' => [
                'Jakarta Pusat', 'Jakarta Utara', 'Jakarta Barat', 'Jakarta Selatan', 'Jakarta Timur',
            ],
            'DI Yogyakarta' => [
                'Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul',
            ],
            'Banten' => [
                'Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon',
            ],
            'Bali' => [
                'Denpasar', 'Badung', 'Gianyar', 'Tabanan', 'Buleleng',
            ],
            'Sumatera Utara' => ['Medan', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi'],
            'Sumatera Selatan' => ['Palembang', 'Prabumulih', 'Lubuklinggau'],
            'Sulawesi Selatan' => ['Makassar', 'Parepare', 'Palopo'],
            'Kalimantan Timur' => ['Samarinda', 'Balikpapan', 'Bontang'],
        ];
    }
}