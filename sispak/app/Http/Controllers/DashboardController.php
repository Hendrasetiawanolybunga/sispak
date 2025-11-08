<?php

namespace App\Http\Controllers;

use App\Models\FaktorRisiko;
use App\Models\RisikoStunting;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengambil data ringkasan dari database
        $jumlahFaktorRisiko = FaktorRisiko::count();
        $jumlahRisikoStunting = RisikoStunting::count();
        $jumlahUser = User::count();

        // Mengirim data ke view dashboard
        return view('dashboard.index', compact('jumlahFaktorRisiko', 'jumlahRisikoStunting', 'jumlahUser'));
    }
}