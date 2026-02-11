@extends('layouts.dokter')

@section('title', 'Periksa Pasien')
@section('page-title', 'Pemeriksaan Pasien')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Data Pasien</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>No. Antrian</th>
                        <td><span class="badge bg-primary fs-4">{{ $pendaftaran->no_antrian }}</span></td>
                    </tr>
                    <tr>
                        <th>No. RM</th>
                        <td>{{ $pendaftaran->pasien->no_rm }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $pendaftaran->pasien->user->nama_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $pendaftaran->pasien->tanggal_lahir ? $pendaftaran->pasien->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $pendaftaran->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    </tr>
                    <tr>
                        <th>Keluhan</th>
                        <td>{{ $pendaftaran->keluhan }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Medis</h5>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                @forelse($pendaftaran->pasien->rekamMedis->take(5) as $rm)
                <div class="border-bottom pb-2 mb-2">
                    <small class="text-muted">{{ $rm->tanggal_periksa->format('d/m/Y') }} - {{ $rm->dokter->user->nama_lengkap }}</small>
                    <p class="mb-0"><strong>Diagnosa:</strong> {{ $rm->diagnosa }}</p>
                </div>
                @empty
                <p class="text-muted mb-0">Belum ada riwayat medis</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-file-medical me-2"></i>Form Rekam Medis</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('dokter.simpan-rekam-medis', $pendaftaran) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Diagnosa <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="diagnosa" rows="3" required placeholder="Masukkan diagnosa penyakit...">{{ old('diagnosa') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tindakan</label>
                        <textarea class="form-control" name="tindakan" rows="2" placeholder="Tindakan yang dilakukan...">{{ old('tindakan') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Resep Obat</label>
                        <textarea class="form-control" name="resep_obat" rows="3" placeholder="Daftar obat yang diresepkan...">{{ old('resep_obat') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" name="catatan" rows="2" placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i>Simpan & Selesai
                        </button>
                        <a href="{{ route('dokter.antrian') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
