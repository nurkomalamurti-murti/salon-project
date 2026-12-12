<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelanggans = [
            [
                'nama' => 'Siti Aisyah',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Melati No. 12, Kelurahan Sukamaju',
                'layanan' => 'Creambath & Hair Spa',
                'tanggal_daftar' => '2026-12-01',
            ],
            [
                'nama' => 'Rina Kusuma',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '082198765432',
                'alamat' => 'Jl. Anggrek Raya No. 45, Perumahan Indah',
                'layanan' => 'Potong Rambut & Blow',
                'tanggal_daftar' => '2026-12-03',
            ],
            [
                'nama' => 'Budi Santoso',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '085611223344',
                'alamat' => 'Jl. Kenanga No. 8, Kecamatan Tengah',
                'layanan' => 'Potong Rambut & Cuci',
                'tanggal_daftar' => '2026-12-05',
            ],
            [
                'nama' => 'Dewi Lestari',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081377889900',
                'alamat' => 'Jl. Mawar No. 27, Kompleks Griya Asri',
                'layanan' => 'Smoothing Keratin',
                'tanggal_daftar' => '2026-12-08',
            ],
            [
                'nama' => 'Nadia Putri',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '087855667788',
                'alamat' => 'Jl. Dahlia No. 19, Kelurahan Harapan Jaya',
                'layanan' => 'Facial & Perawatan Wajah',
                'tanggal_daftar' => '2026-12-10',
            ],
        ];

        foreach ($pelanggans as $pelanggan) {
            Pelanggan::create($pelanggan);
        }
    }
}
