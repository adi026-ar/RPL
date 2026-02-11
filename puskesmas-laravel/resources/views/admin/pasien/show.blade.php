@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('page-title', 'Detail Pasien')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pasien</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>No. RM</th>
                        <td><span class="badge bg-primary">{{ $pasien->no_rm }}</span></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $pasien->user->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>NIK</th>
                        <td>{{ $pasien->nik ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $pasien->tanggal_lahir ? $pasien->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pasien->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $pasien->no_telepon ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-file-medical me-2"></i>Riwayat Rekam Medis</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Dokter</th>
                                <th>Diagnosa</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pasien->rekamMedis as $rm)
                            <tr>
                                <td>{{ $rm->tanggal_periksa->format('d/m/Y') }}</td>
                                <td>{{ $rm->dokter->user->nama_lengkap }}</td>
                                <td>{{ $rm->diagnosa }}</td>
                                <td>{{ $rm->tindakan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada rekam medis</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.pasien.index') }}" class="btn btn-secondary mt-3">
    <i class="fas fa-arrow-left me-1"></i>Kembali
</a>
@endsection
