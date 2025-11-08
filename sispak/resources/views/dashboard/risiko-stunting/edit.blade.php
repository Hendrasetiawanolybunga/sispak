@extends('layouts.app')

@section('title', 'Edit Risiko Stunting - Sispak Risiko Stunting')

@section('header', 'Edit Risiko Stunting')

@section('actions')
    <a href="{{ route('dashboard.risiko-stunting.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('dashboard.risiko-stunting.update', $risikoStunting) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kode_risiko" class="form-label">Kode Risiko</label>
                        <input type="text" class="form-control @error('kode_risiko') is-invalid @enderror" 
                               id="kode_risiko" name="kode_risiko" value="{{ old('kode_risiko', $risikoStunting->kode_risiko) }}" required>
                        @error('kode_risiko')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="nama_risiko" class="form-label">Nama Risiko</label>
                        <input type="text" class="form-control @error('nama_risiko') is-invalid @enderror" 
                               id="nama_risiko" name="nama_risiko" value="{{ old('nama_risiko', $risikoStunting->nama_risiko) }}" required>
                        @error('nama_risiko')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $risikoStunting->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="solusi" class="form-label">Solusi/Saran</label>
                        <textarea class="form-control @error('solusi') is-invalid @enderror" 
                                  id="solusi" name="solusi" rows="4" required>{{ old('solusi', $risikoStunting->solusi) }}</textarea>
                        @error('solusi')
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