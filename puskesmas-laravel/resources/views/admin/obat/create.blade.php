@extends('layouts.admin')

@section('title', 'Tambah Obat')
@section('page-title', 'Tambah Obat Baru')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.obat.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="nama_obat" value="{{ old('nama_obat') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis</label>
                    <input type="text" class="form-control" name="jenis" value="{{ old('jenis') }}" placeholder="Tablet, Sirup, Kapsul, dll">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" class="form-control" name="satuan" value="{{ old('satuan') }}" placeholder="Strip, Botol, Box, dll">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" name="harga" value="{{ old('harga', 0) }}" min="0" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea class="form-control" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
                <a href="{{ route('admin.obat.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
