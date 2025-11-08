<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RisikoStunting;
use App\Models\FaktorRisiko;

class FaktorRisikoStuntingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all risiko stunting and faktor risiko
        $risikoStunting = RisikoStunting::all();
        $faktorRisiko = FaktorRisiko::all();

        // Define rules for each risiko stunting
        // Risiko Rendah (R01) - fewer factors
        $risikoRendah = $risikoStunting->where('kode_risiko', 'R01')->first();
        if ($risikoRendah) {
            $faktorRisikoRendah = $faktorRisiko->whereIn('kode_faktor', ['F01', 'F02', 'F03'])->pluck('id')->toArray();
            $risikoRendah->faktorRisiko()->attach($faktorRisikoRendah, ['bobot' => 0.3]);
        }

        // Risiko Sedang (R02) - moderate factors
        $risikoSedang = $risikoStunting->where('kode_risiko', 'R02')->first();
        if ($risikoSedang) {
            $faktorRisikoSedang = $faktorRisiko->whereIn('kode_faktor', ['F03', 'F04', 'F05', 'F06'])->pluck('id')->toArray();
            $risikoSedang->faktorRisiko()->attach($faktorRisikoSedang, ['bobot' => 0.6]);
        }

        // Risiko Tinggi (R03) - many factors
        $risikoTinggi = $risikoStunting->where('kode_risiko', 'R03')->first();
        if ($risikoTinggi) {
            $faktorRisikoTinggi = $faktorRisiko->whereIn('kode_faktor', ['F01', 'F02', 'F03', 'F04', 'F05', 'F06', 'F07', 'F08', 'F09'])->pluck('id')->toArray();
            $risikoTinggi->faktorRisiko()->attach($faktorRisikoTinggi, ['bobot' => 0.9]);
        }
    }
}