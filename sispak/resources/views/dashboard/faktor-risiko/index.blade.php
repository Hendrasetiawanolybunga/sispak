@extends('layouts.app')

@section('title', 'Faktor Risiko - Sispak Risiko Stunting')

@section('header', 'Faktor Risiko')

@section('actions')
    <a href="{{ route('dashboard.faktor-risiko.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Faktor Risiko
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        @if($faktorRisiko->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Kode Faktor</th>
                            <th>Nama Faktor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faktorRisiko as $faktor)
                        <tr>
                            <td>{{ $faktor->kode_faktor }}</td>
                            <td>{{ $faktor->nama_faktor }}</td>
                            <td>
                                <a href="{{ route('dashboard.faktor-risiko.edit', $faktor) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('dashboard.faktor-risiko.destroy', $faktor) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus faktor risiko ini?')">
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
            <div class="text-center">
                <p>Tidak ada data faktor risiko.</p>
                <a href="{{ route('dashboard.faktor-risiko.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Faktor Risiko Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection