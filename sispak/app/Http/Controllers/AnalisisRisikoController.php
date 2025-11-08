<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\FaktorRisiko;
use App\Models\RisikoStunting;
use App\Models\Analisis;
use App\Models\DetailAnalisis;
use Illuminate\Http\Request;

class AnalisisRisikoController extends Controller
{
    /**
     * Display the analysis form with balita data and faktor risiko options.
     */
    public function index()
    {
        $faktorRisiko = FaktorRisiko::all();
        return view('frontend.index', compact('faktorRisiko'));
    }
    public function analisis()
    {
        $faktorRisiko = FaktorRisiko::all();
        return view('frontend.analisis', compact('faktorRisiko'));
    }

    /**
     * Process the forward chaining analysis.
     */
    public function proses(Request $request)
    {
        // Validate the request
        $request->validate([
            'nama_balita' => 'required',
            'alamat' => 'required',
            'nomor_telp' => 'required',
            'faktor_risiko' => 'required|array|min:1',
            'faktor_risiko.*' => 'exists:faktor_risiko,id',
        ]);

        // Create or find the balita
        $balita = Balita::create([
            'nama_balita' => $request->nama_balita,
            'alamat' => $request->alamat,
            'nomor_telp' => $request->nomor_telp,
        ]);

        // Get selected faktor risiko
        $selectedFaktorRisiko = $request->faktor_risiko;

        // Implement forward chaining logic
        // Find all risiko stunting that have rules with the selected faktor risiko
        $risikoStuntingList = RisikoStunting::whereHas('faktorRisiko', function($query) use ($selectedFaktorRisiko) {
            $query->whereIn('faktor_risiko.id', $selectedFaktorRisiko);
        })->with(['faktorRisiko' => function($query) use ($selectedFaktorRisiko) {
            $query->whereIn('faktor_risiko.id', $selectedFaktorRisiko);
        }])->get();

        // Calculate certainty factor for each risiko stunting
        $risikoScores = [];

        foreach ($risikoStuntingList as $risiko) {
            $matchingFaktor = $risiko->faktorRisiko;
            $totalBobot = 0;
            $matchedCount = 0;

            foreach ($matchingFaktor as $faktor) {
                if (in_array($faktor->id, $selectedFaktorRisiko)) {
                    $totalBobot += $faktor->pivot->bobot;
                    $matchedCount++;
                }
            }

            // Calculate certainty factor (CF) based on matched factors
            if ($matchedCount > 0) {
                $cf = $totalBobot / count($risiko->faktorRisiko);
                $risikoScores[$risiko->id] = [
                    'risiko' => $risiko,
                    'cf' => $cf,
                    'matched_count' => $matchedCount,
                ];
            }
        }

        // Find the risiko stunting with the highest CF and most matched factors
        $bestMatch = null;
        $highestCF = 0;
        $mostMatches = 0;

        foreach ($risikoScores as $risikoId => $data) {
            if ($data['matched_count'] > $mostMatches || 
                ($data['matched_count'] == $mostMatches && $data['cf'] > $highestCF)) {
                $bestMatch = $data['risiko'];
                $highestCF = $data['cf'];
                $mostMatches = $data['matched_count'];
            }
        }

        // If no match found, use a default risiko stunting or create a "normal" category
        if (!$bestMatch) {
            $bestMatch = RisikoStunting::first(); // Fallback to first risiko
            $highestCF = 0.1; // Minimum CF
        }

        // Create the analysis record
        $analisis = Analisis::create([
            'balita_id' => $balita->id,
            'risiko_stunting_id' => $bestMatch->id,
            'cf_hasil' => $highestCF,
        ]);

        // Create detail analysis records for each selected faktor risiko
        foreach ($selectedFaktorRisiko as $faktorId) {
            DetailAnalisis::create([
                'analisis_id' => $analisis->id,
                'faktor_risiko_id' => $faktorId,
            ]);
        }

        // Redirect to the result page
        return redirect()->route('frontend.hasil', $analisis);
    }

    /**
     * Display the analysis result.
     */
    public function hasil(Analisis $analisis)
    {
        return view('frontend.hasil', compact('analisis'));
    }
}