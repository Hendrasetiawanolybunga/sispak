<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom role pada tabel users dengan tipe ENUM('admin','pakar') dan default 'pakar'
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pakar'])->default('pakar')->after('password');
            // Menambahkan komentar untuk menjelaskan fungsi kolom
            $table->comment('Kolom role untuk menentukan hak akses pengguna (admin atau pakar)');
        });
    }

    /**
     * Reverse the migrations.
     * Menghapus kolom role dari tabel users
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};