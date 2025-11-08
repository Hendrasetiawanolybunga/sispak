<?php

namespace App\Http\Controllers;

use App\Models\FaktorRisiko;
use App\Models\RisikoStunting;
use Illuminate\Http\Request;

class ManajemenRisikoController extends Controller
{
    /**
     * Display a listing of the Faktor Risiko.
     */
    public function indexFaktorRisiko()
    {
        $faktorRisiko = FaktorRisiko::all();
        return view('dashboard.faktor-risiko.index', compact('faktorRisiko'));
    }

    /**
     * Show the form for creating a new Faktor Risiko.
     */
    public function createFaktorRisiko()
    {
        return view('dashboard.faktor-risiko.create');
    }

    /**
     * Store a newly created Faktor Risiko in storage.
     */
    public function storeFaktorRisiko(Request $request)
    {
        $request->validate([
            'kode_faktor' => 'required|unique:faktor_risiko,kode_faktor',
            'nama_faktor' => 'required',
        ]);

        FaktorRisiko::create($request->all());

        return redirect()->route('dashboard.faktor-risiko.index')
                         ->with('success', 'Faktor Risiko berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified Faktor Risiko.
     */
    public function editFaktorRisiko(FaktorRisiko $faktorRisiko)
    {
        return view('dashboard.faktor-risiko.edit', compact('faktorRisiko'));
    }

    /**
     * Update the specified Faktor Risiko in storage.
     */
    public function updateFaktorRisiko(Request $request, FaktorRisiko $faktorRisiko)
    {
        $request->validate([
            'kode_faktor' => 'required|unique:faktor_risiko,kode_faktor,' . $faktorRisiko->id,
            'nama_faktor' => 'required',
        ]);

        $faktorRisiko->update($request->all());

        return redirect()->route('dashboard.faktor-risiko.index')
                         ->with('success', 'Faktor Risiko berhasil diperbarui.');
    }

    /**
     * Remove the specified Faktor Risiko from storage.
     */
    public function destroyFaktorRisiko(FaktorRisiko $faktorRisiko)
    {
        $faktorRisiko->delete();

        return redirect()->route('dashboard.faktor-risiko.index')
                         ->with('success', 'Faktor Risiko berhasil dihapus.');
    }

    /**
     * Display a listing of the Risiko Stunting.
     */
    public function indexRisikoStunting()
    {
        $risikoStunting = RisikoStunting::all();
        return view('dashboard.risiko-stunting.index', compact('risikoStunting'));
    }

    /**
     * Show the form for creating a new Risiko Stunting.
     */
    public function createRisikoStunting()
    {
        return view('dashboard.risiko-stunting.create');
    }

    /**
     * Store a newly created Risiko Stunting in storage.
     */
    public function storeRisikoStunting(Request $request)
    {
        $request->validate([
            'kode_risiko' => 'required|unique:risiko_stunting,kode_risiko',
            'nama_risiko' => 'required',
            'deskripsi' => 'required',
            'solusi' => 'required',
        ]);

        RisikoStunting::create($request->all());

        return redirect()->route('dashboard.risiko-stunting.index')
                         ->with('success', 'Risiko Stunting berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified Risiko Stunting.
     */
    public function editRisikoStunting(RisikoStunting $risikoStunting)
    {
        return view('dashboard.risiko-stunting.edit', compact('risikoStunting'));
    }

    /**
     * Update the specified Risiko Stunting in storage.
     */
    public function updateRisikoStunting(Request $request, RisikoStunting $risikoStunting)
    {
        $request->validate([
            'kode_risiko' => 'required|unique:risiko_stunting,kode_risiko,' . $risikoStunting->id,
            'nama_risiko' => 'required',
            'deskripsi' => 'required',
            'solusi' => 'required',
        ]);

        $risikoStunting->update($request->all());

        return redirect()->route('dashboard.risiko-stunting.index')
                         ->with('success', 'Risiko Stunting berhasil diperbarui.');
    }

    /**
     * Remove the specified Risiko Stunting from storage.
     */
    public function destroyRisikoStunting(RisikoStunting $risikoStunting)
    {
        $risikoStunting->delete();

        return redirect()->route('dashboard.risiko-stunting.index')
                         ->with('success', 'Risiko Stunting berhasil dihapus.');
    }
}