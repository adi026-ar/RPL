@extends('layouts.admin')

@section('title', 'Laporan Pendaftaran')
@section('page-title', 'Laporan Pendaftaran')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <form action="" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" name="tanggal_mulai" value="{{ request('tanggal_mulai', $tanggalMulai) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" name="tanggal_akhir" value="{{ request('tanggal_akhir', $tanggalAkhir) }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Antrian</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->tanggal_daftar->format('d/m/Y') }}</td>
                        <td><span class="badge bg-primary">{{ $p->no_antrian }}</span></td>
                        <td>{{ $p->pasien->user->nama_lengkap }}</td>
                        <td>{{ $p->dokter->user->nama_lengkap }}</td>
                        <td>{{ Str::limit($p->keluhan, 30) }}</td>
                        <td>
                            @if($p->status == 'menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($p->status == 'diperiksa')
                                <span class="badge bg-info">Diperiksa</span>
                            @elseif($p->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pendaftaran</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <strong>Total Pendaftaran: {{ $pendaftarans->count() }}</strong>
        </div>
    </div>
</div>
@endsection
