@extends('layouts.dokter')

@section('title', 'Antrian Pasien')
@section('page-title', 'Antrian Pasien')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-list-ol me-2"></i>Daftar Antrian - {{ now()->format('d M Y') }}</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No. Antrian</th>
                        <th>Pasien</th>
                        <th>No. RM</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antrians as $antrian)
                    <tr>
                        <td><span class="badge bg-primary fs-5">{{ $antrian->no_antrian }}</span></td>
                        <td>{{ $antrian->pasien->user->nama_lengkap }}</td>
                        <td>{{ $antrian->pasien->no_rm }}</td>
                        <td>{{ Str::limit($antrian->keluhan, 50) }}</td>
                        <td>
                            @if($antrian->status == 'menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($antrian->status == 'diperiksa')
                                <span class="badge bg-info">Diperiksa</span>
                            @elseif($antrian->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                        <td>
                            @if($antrian->status == 'menunggu')
                            <form action="{{ route('dokter.panggil', $antrian) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-phone me-1"></i>Panggil
                                </button>
                            </form>
                            @elseif($antrian->status == 'diperiksa')
                            <a href="{{ route('dokter.periksa', $antrian) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-stethoscope me-1"></i>Periksa
                            </a>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada antrian hari ini</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
