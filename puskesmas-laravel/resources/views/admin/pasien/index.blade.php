@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('page-title', 'Data Pasien')

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Pasien</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. RM</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasiens as $index => $pasien)
                    <tr>
                        <td>{{ $pasiens->firstItem() + $index }}</td>
                        <td><span class="badge bg-primary">{{ $pasien->no_rm }}</span></td>
                        <td>{{ $pasien->user->nama_lengkap }}</td>
                        <td>{{ $pasien->nik ?? '-' }}</td>
                        <td>{{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ $pasien->no_telepon ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.pasien.show', $pasien) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.pasien.destroy', $pasien) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pasien ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data pasien</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pasiens->links() }}
    </div>
</div>
@endsection
