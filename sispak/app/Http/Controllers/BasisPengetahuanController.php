<?php

namespace App\Http\Controllers;

use App\Models\RisikoStunting;
use App\Models\FaktorRisiko;
use Illuminate\Http\Request;

class BasisPengetahuanController extends Controller
{
    /**
     * Display the rule management page for a specific Risiko Stunting.
     */
    public function index(RisikoStunting $risikoStunting)
    {
        // Get all faktor risiko
        $faktorRisiko = FaktorRisiko::all();
        
        // Get existing rules for this risiko stunting
        $existingRules = $risikoStunting->faktorRisiko()->pluck('faktor_risiko_id')->toArray();
        
        return view('dashboard.risiko-stunting.rules', compact('risikoStunting', 'faktorRisiko', 'existingRules'));
    }

    /**
     * Store a new rule for a Risiko Stunting.
     */
    public function store(Request $request, RisikoStunting $risikoStunting)
    {
        $request->validate([
            'faktor_risiko_id' => 'required|exists:faktor_risiko,id',
            'bobot' => 'required|numeric|min:0|max:1',
        ]);

        // Attach the faktor risiko to the risiko stunting with the weight
        $risikoStunting->faktorRisiko()->attach($request->faktor_risiko_id, [
            'bobot' => $request->bobot
        ]);

        return redirect()->route('dashboard.risiko-stunting.rules', $risikoStunting)
                         ->with('success', 'Rule berhasil ditambahkan.');
    }

    /**
     * Remove a rule for a Risiko Stunting.
     */
    public function destroy(RisikoStunting $risikoStunting, FaktorRisiko $faktorRisiko)
    {
        // Detach the faktor risiko from the risiko stunting
        $risikoStunting->faktorRisiko()->detach($faktorRisiko->id);

        return redirect()->route('dashboard.risiko-stunting.rules', $risikoStunting)
                         ->with('success', 'Rule berhasil dihapus.');
    }
}