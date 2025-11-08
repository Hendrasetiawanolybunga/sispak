<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FaktorRisiko;

class FaktorRisikoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faktorRisiko = [
            [
                'kode_faktor' => 'F01',
                'nama_faktor' => 'Riwayat Berat Badan Lahir Rendah',
            ],
            [
                'kode_faktor' => 'F02',
                'nama_faktor' => 'Riwayat Prematur',
            ],
            [
                'kode_faktor' => 'F03',
                'nama_faktor' => 'Riwayat Ibu Kurang Gizi',
            ],
            [
                'kode_faktor' => 'F04',
                'nama_faktor' => 'Riwayat Infeksi Berulang',
            ],
            [
                'kode_faktor' => 'F05',
                'nama_faktor' => 'Sanitasi Lingkungan Buruk',
            ],
            [
                'kode_faktor' => 'F06',
                'nama_faktor' => 'Pola Asuh Tidak Mendukung',
            ],
            [
                'kode_faktor' => 'F07',
                'nama_faktor' => 'Kurang Stimulasi Perkembangan',
            ],
            [
                'kode_faktor' => 'F08',
                'nama_faktor' => 'Riwayat Keluarga Stunting',
            ],
            [
                'kode_faktor' => 'F09',
                'nama_faktor' => 'Kurangnya Akses Pelayanan Kesehatan',
            ],
        ];

        foreach ($faktorRisiko as $faktor) {
            FaktorRisiko::create($faktor);
        }
    }
}