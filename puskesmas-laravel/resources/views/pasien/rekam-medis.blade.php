@extends('layouts.pasien')

@section('title', 'Rekam Medis')
@section('page-title', 'Rekam Medis Saya')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-file-medical me-2"></i>Riwayat Rekam Medis</h5>
    </div>
    <div class="card-body">
        @forelse($pasien->rekamMedis as $rm)
        <div class="card mb-3">
            <div class="card-header bg-light d-flex justify-content-between">
                <span><i class="fas fa-calendar me-2"></i>{{ $rm->tanggal_periksa->format('d M Y') }}</span>
                <span><i class="fas fa-user-md me-2"></i>{{ $rm->dokter->user->nama_lengkap }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Diagnosa:</h6>
                        <p>{{ $rm->diagnosa }}</p>
                        
                        @if($rm->tindakan)
                        <h6 class="text-primary">Tindakan:</h6>
                        <p>{{ $rm->tindakan }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        @if($rm->resep_obat)
                        <h6 class="text-primary">Resep Obat:</h6>
                        <p>{{ $rm->resep_obat }}</p>
                        @endif
                        
                        @if($rm->catatan)
                        <h6 class="text-primary">Catatan:</h6>
                        <p>{{ $rm->catatan }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5">
            <i class="fas fa-file-medical fa-4x text-muted mb-3"></i>
            <p class="text-muted">Belum ada rekam medis</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
