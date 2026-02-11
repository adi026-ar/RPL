@extends('layouts.pasien')

@section('title', 'Daftar Berobat')
@section('page-title', 'Pendaftaran Berobat')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-plus me-2"></i>Form Pendaftaran Berobat</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pasien.daftar.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Dokter <span class="text-danger">*</span></label>
                        <select class="form-select" name="dokter_id" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach($dokters as $dokter)
                            <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                {{ $dokter->user->nama_lengkap }} 
                                @if($dokter->spesialisasi)
                                    - {{ $dokter->spesialisasi }}
                                @endif
                                @if($dokter->jadwal_praktik)
                                    ({{ $dokter->jadwal_praktik }})
                                @endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kunjungan <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal_daftar" 
                               value="{{ old('tanggal_daftar', date('Y-m-d')) }}" 
                               min="{{ date('Y-m-d') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Keluhan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="keluhan" rows="4" required 
                                  placeholder="Jelaskan keluhan Anda...">{{ old('keluhan') }}</textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Jadwal Dokter</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Dokter</th>
                                <th>Spesialisasi</th>
                                <th>Jadwal Praktik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dokters as $dokter)
                            <tr>
                                <td>{{ $dokter->user->nama_lengkap }}</td>
                                <td>{{ $dokter->spesialisasi ?? 'Umum' }}</td>
                                <td>{{ $dokter->jadwal_praktik ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
