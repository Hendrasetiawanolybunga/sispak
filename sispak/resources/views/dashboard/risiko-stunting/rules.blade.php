@extends('layouts.app')

@section('title', 'Basis Pengetahuan - Sispak Risiko Stunting')

@section('header', 'Basis Pengetahuan: ' . $risikoStunting->nama_risiko)

@section('actions')
    <a href="{{ route('dashboard.risiko-stunting.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus"></i> Tambah Rule</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('dashboard.risiko-stunting.rules.store', $risikoStunting) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="faktor_risiko_id" class="form-label">Faktor Risiko</label>
                        <select class="form-control @error('faktor_risiko_id') is-invalid @enderror" 
                                id="faktor_risiko_id" name="faktor_risiko_id" required>
                            <option value="">Pilih Faktor Risiko</option>
                            @foreach($faktorRisiko as $faktor)
                                <option value="{{ $faktor->id }}" {{ old('faktor_risiko_id') == $faktor->id ? 'selected' : '' }}>
                                    {{ $faktor->kode_faktor }} - {{ $faktor->nama_faktor }}
                                </option>
                            @endforeach
                        </select>
                        @error('faktor_risiko_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="bobot" class="form-label">Bobot (0.0 - 1.0)</label>
                        <input type="number" step="0.01" min="0" max="1" 
                               class="form-control @error('bobot') is-invalid @enderror" 
                               id="bobot" name="bobot" value="{{ old('bobot') }}" required>
                        @error('bobot')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Tambah Rule
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Rules yang Ada</h5>
            </div>
            <div class="card-body">
                @if($risikoStunting->faktorRisiko->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode Faktor</th>
                                    <th>Nama Faktor</th>
                                    <th>Bobot</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($risikoStunting->faktorRisiko as $faktor)
                                <tr>
                                    <td>{{ $faktor->kode_faktor }}</td>
                                    <td>{{ $faktor->nama_faktor }}</td>
                                    <td>{{ $faktor->pivot->bobot }}</td>
                                    <td>
                                        <form action="{{ route('dashboard.risiko-stunting.rules.destroy', [$risikoStunting, $faktor]) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus rule ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">Belum ada rule yang ditambahkan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection