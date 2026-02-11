@extends('layouts.dokter')

@section('title', 'Riwayat Pemeriksaan')
@section('page-title', 'Riwayat Pemeriksaan')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Daftar Riwayat Pemeriksaan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pasien</th>
                        <th>No. RM</th>
                        <th>Diagnosa</th>
                        <th>Tindakan</th>
                        <th>Resep</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis as $rm)
                    <tr>
                        <td>{{ $rm->tanggal_periksa->format('d/m/Y') }}</td>
                        <td>{{ $rm->pasien->user->nama_lengkap }}</td>
                        <td><span class="badge bg-primary">{{ $rm->pasien->no_rm }}</span></td>
                        <td>{{ Str::limit($rm->diagnosa, 40) }}</td>
                        <td>{{ $rm->tindakan ? Str::limit($rm->tindakan, 30) : '-' }}</td>
                        <td>{{ $rm->resep_obat ? Str::limit($rm->resep_obat, 30) : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada riwayat pemeriksaan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $rekamMedis->links() }}
    </div>
</div>
@endsection
