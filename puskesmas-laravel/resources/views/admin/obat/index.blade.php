@extends('layouts.admin')

@section('title', 'Data Obat')
@section('page-title', 'Data Obat')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-pills me-2"></i>Daftar Obat</h5>
        <a href="{{ route('admin.obat.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Obat
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obats as $index => $obat)
                    <tr>
                        <td>{{ $obats->firstItem() + $index }}</td>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->jenis ?? '-' }}</td>
                        <td>{{ $obat->satuan ?? '-' }}</td>
                        <td>
                            @if($obat->stok <= 10)
                                <span class="badge bg-danger">{{ $obat->stok }}</span>
                            @else
                                <span class="badge bg-success">{{ $obat->stok }}</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.obat.edit', $obat) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.obat.destroy', $obat) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus obat ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data obat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $obats->links() }}
    </div>
</div>
@endsection
