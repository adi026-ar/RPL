@extends('layouts.pasien')

@section('title', 'Dashboard Pasien')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5><i class="fas fa-id-card me-2"></i>Informasi Pasien</h5>
                <hr>
                <p class="mb-1"><strong>No. Rekam Medis:</strong></p>
                <h4>{{ $pasien->no_rm }}</h4>
                <p class="mb-1 mt-3"><strong>Nama:</strong></p>
                <p class="mb-0">{{ $pasien->user->nama_lengkap }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if($pendaftaranAktif)
        <div class="card border-warning mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Pendaftaran Aktif</h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <span class="badge bg-warning text-dark fs-1 p-3">{{ $pendaftaranAktif->no_antrian }}</span>
                        <p class="mt-2 mb-0">No. Antrian</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Tanggal:</strong> {{ $pendaftaranAktif->tanggal_daftar->format('d M Y') }}</p>
                        <p class="mb-1"><strong>Dokter:</strong> {{ $pendaftaranAktif->dokter->user->nama_lengkap }}</p>
                        <p class="mb-1"><strong>Status:</strong> 
                            @if($pendaftaranAktif->status == 'menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @else
                                <span class="badge bg-info">Sedang Diperiksa</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-3 text-end">
                        @if($pendaftaranAktif->status == 'menunggu')
                        <form action="{{ route('pasien.batal', $pendaftaranAktif) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Batalkan pendaftaran?')">
                                <i class="fas fa-times me-1"></i>Batalkan
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card mb-4">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-plus fa-4x text-primary mb-3"></i>
                <h5>Belum ada pendaftaran aktif</h5>
                <p class="text-muted">Silakan daftar untuk berobat</p>
                <a href="{{ route('pasien.daftar') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Daftar Berobat
                </a>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Kunjungan Terakhir</h5>
            </div>
            <div class="card-body">
                @if($riwayatKunjungan->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Dokter</th>
                                <th>Diagnosa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatKunjungan as $riwayat)
                            <tr>
                                <td>{{ $riwayat->tanggal_daftar->format('d/m/Y') }}</td>
                                <td>{{ $riwayat->dokter->user->nama_lengkap }}</td>
                                <td>{{ $riwayat->rekamMedis ? Str::limit($riwayat->rekamMedis->diagnosa, 40) : '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center mb-0">Belum ada riwayat kunjungan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
