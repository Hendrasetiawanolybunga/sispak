@extends('frontend.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-stethoscope"></i> Analisis Risiko Stunting</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('frontend.analisis.proses') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="nama_balita" class="form-label">Nama Balita</label>
                        <input type="text" class="form-control @error('nama_balita') is-invalid @enderror" 
                               id="nama_balita" name="nama_balita" value="{{ old('nama_balita') }}" required>
                        @error('nama_balita')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="nomor_telp" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control @error('nomor_telp') is-invalid @enderror" 
                               id="nomor_telp" name="nomor_telp" value="{{ old('nomor_telp') }}" required>
                        @error('nomor_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Faktor Risiko</label>
                        <div class="row">
                            @foreach($faktorRisiko as $faktor)
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input @error('faktor_risiko') is-invalid @enderror" 
                                           type="checkbox" name="faktor_risiko[]" value="{{ $faktor->id }}" 
                                           id="faktor_{{ $faktor->id }}">
                                    <label class="form-check-label" for="faktor_{{ $faktor->id }}">
                                        {{ $faktor->kode_faktor }} - {{ $faktor->nama_faktor }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @error('faktor_risiko')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calculator"></i> Proses Analisis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection