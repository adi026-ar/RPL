@extends('layouts.admin')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Data Dokter')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.dokter.update', $dokter) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama_lengkap" 
                           value="{{ old('nama_lengkap', $dokter->user->nama_lengkap) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Spesialisasi</label>
                    <input type="text" class="form-control" name="spesialisasi" 
                           value="{{ old('spesialisasi', $dokter->spesialisasi) }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" name="no_telepon" 
                           value="{{ old('no_telepon', $dokter->no_telepon) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" 
                           value="{{ old('email', $dokter->user->email) }}">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jadwal Praktik</label>
                    <input type="text" class="form-control" name="jadwal_praktik" 
                           value="{{ old('jadwal_praktik', $dokter->jadwal_praktik) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" name="status" required>
                        <option value="aktif" {{ $dokter->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $dokter->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Update
                </button>
                <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
