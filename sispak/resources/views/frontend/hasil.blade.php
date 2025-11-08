@extends('frontend.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-file-medical"></i> Hasil Analisis Risiko Stunting</h4>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>Data Balita</h5>
                        <table class="table table-sm">
                            <tr>
                                <th>Nama:</th>
                                <td>{{ $analisis->balita->nama_balita }}</td>
                            </tr>
                            <tr>
                                <th>Alamat:</th>
                                <td>{{ $analisis->balita->alamat }}</td>
                            </tr>
                            <tr>
                                <th>No. Telp:</th>
                                <td>{{ $analisis->balita->nomor_telp }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Hasil Diagnosis</h5>
                        <table class="table table-sm">
                            <tr>
                                <th>Kategori Risiko:</th>
                                <td>{{ $analisis->risikoStunting->nama_risiko }}</td>
                            </tr>
                            <tr>
                                <th>Kode Risiko:</th>
                                <td>{{ $analisis->risikoStunting->kode_risiko }}</td>
                            </tr>
                            <tr>
                                <th>Nilai CF:</th>
                                <td>{{ number_format($analisis->cf_hasil, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mb-3">
                    <h5>Deskripsi Risiko</h5>
                    <p>{{ $analisis->risikoStunting->deskripsi }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>Solusi/Saran</h5>
                    <p>{{ $analisis->risikoStunting->solusi }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>Faktor Risiko yang Dipilih</h5>
                    <ul>
                        @foreach($analisis->detailAnalisis as $detail)
                        <li>{{ $detail->faktorRisiko->kode_faktor }} - {{ $detail->faktorRisiko->nama_faktor }}</li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('frontend.analisis') }}" class="btn btn-primary">
                        <i class="fas fa-redo"></i> Analisis Ulang
                    </a>
                    <button onclick="window.print()" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Cetak Hasil
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection