@extends('layouts.app')

@section('title', 'Risiko Stunting - Sispak Risiko Stunting')

@section('header', 'Risiko Stunting')

@section('actions')
    <a href="{{ route('dashboard.risiko-stunting.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Risiko Stunting
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        @if($risikoStunting->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Kode Risiko</th>
                            <th>Nama Risiko</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($risikoStunting as $risiko)
                        <tr>
                            <td>{{ $risiko->kode_risiko }}</td>
                            <td>{{ $risiko->nama_risiko }}</td>
                            <td>
                                <a href="{{ route('dashboard.risiko-stunting.rules', $risiko) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-book"></i> Basis Pengetahuan
                                </a>
                                <a href="{{ route('dashboard.risiko-stunting.edit', $risiko) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('dashboard.risiko-stunting.destroy', $risiko) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus risiko stunting ini?')">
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
                <p>Tidak ada data risiko stunting.</p>
                <a href="{{ route('dashboard.risiko-stunting.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Risiko Stunting Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection