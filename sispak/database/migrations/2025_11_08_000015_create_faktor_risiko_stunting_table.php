<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('faktor_risiko_stunting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faktor_risiko_id')->constrained('faktor_risiko')->onDelete('cascade');
            $table->foreignId('risiko_stunting_id')->constrained('risiko_stunting')->onDelete('cascade');
            $table->float('bobot');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktor_risiko_stunting');
    }
};