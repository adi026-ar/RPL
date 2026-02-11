@extends('layouts.app')

@section('title', 'Login ' . ucfirst($role) . ' - Puskesmas')

@php
$colors = [
    'admin' => ['primary' => '#dc3545', 'icon' => 'fa-user-shield', 'btn' => 'btn-danger'],
    'dokter' => ['primary' => '#198754', 'icon' => 'fa-user-md', 'btn' => 'btn-success'],
    'pasien' => ['primary' => '#0d6efd', 'icon' => 'fa-user', 'btn' => 'btn-primary']
];
$config = $colors[$role] ?? $colors['pasien'];
@endphp

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        overflow: hidden;
        max-width: 400px;
        width: 100%;
    }
    .login-header {
        background: {{ $config['primary'] }};
        color: white;
        padding: 30px;
        text-align: center;
    }
    .login-header i {
        font-size: 4rem;
        margin-bottom: 15px;
    }
    .login-body {
        padding: 30px;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
    }
    .btn-login {
        background: {{ $config['primary'] }};
        border: none;
        border-radius: 10px;
        padding: 12px;
        font-weight: bold;
    }
    .btn-login:hover {
        opacity: 0.9;
        background: {{ $config['primary'] }};
    }
    .input-group-text {
        border-radius: 10px 0 0 10px;
        background: #f8f9fa;
    }
    .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }
</style>
@endpush

@section('content')
<div class="login-card">
    <div class="login-header">
        <i class="fas {{ $config['icon'] }}"></i>
        <h3>Login {{ ucfirst($role) }}</h3>
        <p class="mb-0">Puskesmas Sehat</p>
    </div>
    <div class="login-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->has('login'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first('login') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" name="username" 
                           value="{{ old('username') }}" placeholder="Masukkan username" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" name="password" 
                           placeholder="Masukkan password" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-login text-white w-100 mb-3">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
            
            @if($role == 'pasien')
            <div class="text-center">
                <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a></p>
            </div>
            @endif
            
            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
