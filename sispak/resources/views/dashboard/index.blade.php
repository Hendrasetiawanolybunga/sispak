@extends('layouts.app')

@section('title', 'Dashboard - Sispak Risiko Stunting')

@section('header', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-primary">
            <div class="card-body text-center">
                <h5 class="card-title"><i class="fas fa-list fa-2x text-primary"></i></h5>
                <h5 class="card-text">Faktor Risiko</h5>
                <p class="card-text">Kelola faktor-faktor risiko stunting</p>
                <a href="{{ route('dashboard.faktor-risiko.index') }}" class="btn btn-primary">Lihat</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-success">
            <div class="card-body text-center">
                <h5 class="card-title"><i class="fas fa-exclamation-triangle fa-2x text-success"></i></h5>
                <h5 class="card-text">Risiko Stunting</h5>
                <p class="card-text">Kelola kategori risiko stunting</p>
                <a href="{{ route('dashboard.risiko-stunting.index') }}" class="btn btn-success">Lihat</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-info">
            <div class="card-body text-center">
                <h5 class="card-title"><i class="fas fa-book fa-2x text-info"></i></h5>
                <h5 class="card-text">Basis Pengetahuan</h5>
                <p class="card-text">Kelola aturan basis pengetahuan</p>
                <a href="{{ route('dashboard.risiko-stunting.index') }}" class="btn btn-info">Lihat</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <p>Selamat datang di Sistem Pakar Risiko Stunting. Sistem ini menggunakan metode Forward Chaining untuk mendiagnosis risiko stunting pada balita berdasarkan faktor-faktor risiko yang ada.</p>
                <p>Untuk menggunakan sistem:</p>
                <ol>
                    <li>Kelola Faktor Risiko di menu "Faktor Risiko"</li>
                    <li>Kelola Kategori Risiko Stunting di menu "Risiko Stunting"</li>
                    <li>Tentukan aturan basis pengetahuan di menu "Basis Pengetahuan"</li>
                    <li>Gunakan sistem analisis di halaman depan untuk mendiagnosis risiko stunting</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection