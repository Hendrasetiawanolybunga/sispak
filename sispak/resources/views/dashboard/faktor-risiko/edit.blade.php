@extends('layouts.app')

@section('title', 'Edit Faktor Risiko - Sispak Risiko Stunting')

@section('header', 'Edit Faktor Risiko')

@section('actions')
    <a href="{{ route('dashboard.faktor-risiko.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('dashboard.faktor-risiko.update', $faktorRisiko) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kode_faktor" class="form-label">Kode Faktor</label>
                        <input type="text" class="form-control @error('kode_faktor') is-invalid @enderror" 
                               id="kode_faktor" name="kode_faktor" value="{{ old('kode_faktor', $faktorRisiko->kode_faktor) }}" required>
                        @error('kode_faktor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_faktor" class="form-label">Nama Faktor</label>
                        <input type="text" class="form-control @error('nama_faktor') is-invalid @enderror" 
                               id="nama_faktor" name="nama_faktor" value="{{ old('nama_faktor', $faktorRisiko->nama_faktor) }}" required>
                        @error('nama_faktor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection