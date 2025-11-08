<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RisikoStunting;

class RisikoStuntingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $risikoStunting = [
            [
                'kode_risiko' => 'R01',
                'nama_risiko' => 'Risiko Rendah',
                'deskripsi' => 'Balita memiliki faktor risiko yang minim terhadap stunting. Pertumbuhan dan perkembangan balita berada dalam batas normal.',
                'solusi' => 'Lanjutkan pola asuh yang baik, berikan ASI eksklusif hingga 6 bulan, MPASI yang bergizi seimbang, dan rutin melakukan penimbangan serta imunisasi.',
            ],
            [
                'kode_risiko' => 'R02',
                'nama_risiko' => 'Risiko Sedang',
                'deskripsi' => 'Balita memiliki beberapa faktor risiko yang dapat meningkatkan kemungkinan terjadinya stunting. Perlu intervensi lebih intensif untuk mencegah stunting.',
                'solusi' => 'Tingkatkan frekuensi kunjungan ke posyandu, konsultasi dengan tenaga kesehatan, berikan suplemen gizi tambahan, dan perbaiki pola asuh serta sanitasi lingkungan.',
            ],
            [
                'kode_risiko' => 'R03',
                'nama_risiko' => 'Risiko Tinggi',
                'deskripsi' => 'Balita memiliki banyak faktor risiko yang sangat meningkatkan kemungkinan terjadinya stunting. Segera lakukan intervensi medis dan gizi yang intensif.',
                'solusi' => 'Segera rujuk ke fasilitas kesehatan untuk penanganan lebih lanjut, berikan terapi gizi khusus, intensifkan kunjungan rumah, dan libatkan ahli gizi serta konselor untuk pendampingan keluarga.',
            ],
        ];

        foreach ($risikoStunting as $risiko) {
            RisikoStunting::create($risiko);
        }
    }
}