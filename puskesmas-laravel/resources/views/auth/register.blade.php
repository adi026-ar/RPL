@extends('layouts.app')

@section('title', 'Registrasi Pasien - Puskesmas')

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 30px 0;
    }
    .register-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
        max-width: 600px;
        margin: 0 auto;
    }
    .register-header {
        background: #0d6efd;
        color: white;
        padding: 30px;
        text-align: center;
    }
    .register-body {
        padding: 30px;
    }
    .form-control, .form-select {
        border-radius: 10px;
    }
    .btn-register {
        background: #0d6efd;
        border: none;
        border-radius: 10px;
        padding: 12px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="register-card">
        <div class="register-header">
            <i class="fas fa-user-plus fa-3x mb-3"></i>
            <h3>Registrasi Pasien Baru</h3>
            <p class="mb-0">Puskesmas Sehat</p>
        </div>
        <div class="register-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_lengkap" 
                               value="{{ old('nama_lengkap') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nik" 
                               value="{{ old('nik') }}" maxlength="16" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal_lahir" 
                               value="{{ old('tanggal_lahir') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" name="jenis_kelamin" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="no_telepon" 
                               value="{{ old('no_telepon') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                    </div>
                </div>
                
                <hr>
                <h5 class="mb-3">Data Login</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" 
                               value="{{ old('username') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password_confirmation" required>
                </div>
                
                <button type="submit" class="btn btn-register text-white w-100 mb-3">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
                
                <div class="text-center">
                    <p class="mb-0">Sudah punya akun? <a href="{{ route('login', ['role' => 'pasien']) }}">Login disini</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
