@extends('layouts.pasien')

@section('title', 'Riwayat Kunjungan')
@section('page-title', 'Riwayat Kunjungan')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Daftar Riwayat Kunjungan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Antrian</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendaftarans as $p)
                    <tr>
                        <td>{{ $p->tanggal_daftar->format('d/m/Y') }}</td>
                        <td><span class="badge bg-primary">{{ $p->no_antrian }}</span></td>
                        <td>{{ $p->dokter->user->nama_lengkap }}</td>
                        <td>{{ Str::limit($p->keluhan, 40) }}</td>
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
                        <td colspan="5" class="text-center">Belum ada riwayat kunjungan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pendaftarans->links() }}
    </div>
</div>
@endsection
