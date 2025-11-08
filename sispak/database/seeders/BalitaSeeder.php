<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Balita;

class BalitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $balita = [
            [
                'nama_balita' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'nomor_telp' => '081234567890',
            ],
            [
                'nama_balita' => 'Ani Wijaya',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'nomor_telp' => '081298765432',
            ],
        ];

        foreach ($balita as $data) {
            Balita::create($data);
        }
    }
}