@extends('frontend.master')

@section('title', 'Beranda - Sistem Pakar Stunting')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center">
                <h3 class="mb-0"><i class="fas fa-brain"></i> Sistem Pakar Stunting</h3>
            </div>
            <div class="card-body text-center">
                <p class="lead">
                    Selamat datang di Sistem Pakar Stunting. Sistem ini membantu Anda dalam mendiagnosis kemungkinan stunting pada anak berdasarkan gejala yang dialami.
                </p>
                
                <div class="my-4">
                    <i class="fas fa-child fa-5x text-primary"></i>
                </div>
                
                <p>
                    Untuk memulai konsultasi, silakan klik tombol di bawah ini:
                </p>
                
                <a href="{{ route('frontend.analisis') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-stethoscope"></i> Mulai Konsultasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection