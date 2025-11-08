<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder untuk menambahkan akun Admin dan Pakar default.
 * Akun ini digunakan untuk login awal ke sistem dashboard sispak.
 */
class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     * Menambahkan akun admin dan pakar default ke database
     */
    public function run(): void
    {
        // Menambahkan akun admin
        User::updateOrCreate(
            ['email' => 'admin@sispak.test'], // Kondisi pencarian
            [ // Data yang akan dibuat atau diupdate
                'name' => 'Admin Sistem',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]
        );

        // Menambahkan akun pakar 1
        User::updateOrCreate(
            ['email' => 'pakar1@sispak.test'], // Kondisi pencarian
            [ // Data yang akan dibuat atau diupdate
                'name' => 'Pakar 1',
                'password' => Hash::make('password'),
                'role' => 'pakar'
            ]
        );

        // Menambahkan akun pakar 2
        User::updateOrCreate(
            ['email' => 'pakar2@sispak.test'], // Kondisi pencarian
            [ // Data yang akan dibuat atau diupdate
                'name' => 'Pakar 2',
                'password' => Hash::make('password'),
                'role' => 'pakar'
            ]
        );
    }
}