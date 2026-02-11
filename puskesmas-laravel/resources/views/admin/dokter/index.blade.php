@extends('layouts.admin')

@section('title', 'Data Dokter')
@section('page-title', 'Data Dokter')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-user-md me-2"></i>Daftar Dokter</h5>
        <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Dokter
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Spesialisasi</th>
                        <th>No. Telepon</th>
                        <th>Jadwal Praktik</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokters as $index => $dokter)
                    <tr>
                        <td>{{ $dokters->firstItem() + $index }}</td>
                        <td>{{ $dokter->user->nama_lengkap }}</td>
                        <td>{{ $dokter->spesialisasi ?? '-' }}</td>
                        <td>{{ $dokter->no_telepon ?? '-' }}</td>
                        <td>{{ $dokter->jadwal_praktik ?? '-' }}</td>
                        <td>
                            @if($dokter->status == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.dokter.edit', $dokter) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.dokter.destroy', $dokter) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus dokter ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data dokter</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $dokters->links() }}
    </div>
</div>
@endsection
