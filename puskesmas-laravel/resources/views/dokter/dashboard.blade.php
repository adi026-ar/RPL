@extends('layouts.dokter')

@section('title', 'Dashboard Dokter')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h2 class="antrian-number">{{ $antrianHariIni->count() }}</h2>
                <p class="mb-0">Antrian Menunggu</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h2 class="antrian-number">{{ $sedangDiperiksa ? 1 : 0 }}</h2>
                <p class="mb-0">Sedang Diperiksa</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h2 class="antrian-number">{{ $selesaiHariIni }}</h2>
                <p class="mb-0">Selesai Hari Ini</p>
            </div>
        </div>
    </div>
</div>

@if($sedangDiperiksa)
<div class="card mb-4 border-info">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-user-clock me-2"></i>Pasien Sedang Diperiksa</h5>
    </div>
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <span class="badge bg-info fs-1 p-3">{{ $sedangDiperiksa->no_antrian }}</span>
            </div>
            <div class="col-md-6">
                <h5>{{ $sedangDiperiksa->pasien->user->nama_lengkap }}</h5>
                <p class="text-muted mb-1">No. RM: {{ $sedangDiperiksa->pasien->no_rm }}</p>
                <p class="mb-0"><strong>Keluhan:</strong> {{ $sedangDiperiksa->keluhan }}</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('dokter.periksa', $sedangDiperiksa) }}" class="btn btn-success btn-lg">
                    <i class="fas fa-stethoscope me-2"></i>Periksa Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list-ol me-2"></i>Antrian Hari Ini</h5>
        <span class="badge bg-primary">{{ now()->format('d M Y') }}</span>
    </div>
    <div class="card-body">
        @if($antrianHariIni->count() > 0)
        <div class="row g-3">
            @foreach($antrianHariIni as $antrian)
            <div class="col-md-4">
                <div class="card antrian-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="badge bg-warning fs-5">{{ $antrian->no_antrian }}</span>
                            <form action="{{ route('dokter.panggil', $antrian) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-phone me-1"></i>Panggil
                                </button>
                            </form>
                        </div>
                        <h6 class="mt-3">{{ $antrian->pasien->user->nama_lengkap }}</h6>
                        <p class="text-muted small mb-1">No. RM: {{ $antrian->pasien->no_rm }}</p>
                        <p class="small mb-0"><strong>Keluhan:</strong><br>{{ Str::limit($antrian->keluhan, 50) }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-clipboard-check fa-4x text-muted mb-3"></i>
            <p class="text-muted">Tidak ada antrian pasien saat ini</p>
        </div>
        @endif
    </div>
</div>
@endsection
