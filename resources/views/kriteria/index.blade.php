@extends('layouts.admin.app')

@section('title', 'Data Kriteria')

@section('content')

<div class="container-fluid">

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Data Kriteria</h4>
            <p class="text-muted mb-0">Kelola data kriteria penilaian pestisida.</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('kriteria.create') }}" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Daftar Kriteria</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="8%">No</th>
                            <th width="15%">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="15%">Atribut</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kriteria as $item)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="text-center fw-bold">{{ $item->kode_kriteria }}</td>
                                <td>{{ $item->nama_kriteria }}</td>
                                <td class="text-center">
                                    @if($item->atribut == 'benefit')
                                        <span class="badge bg-success px-3 py-2">Benefit</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2">Cost</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('kriteria.edit', $item->id) }}" class="btn btn-warning btn-sm px-3">
                                        <i class="bi bi-pencil-square me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" style="display:inline-block" class="form-delete" data-title="Hapus Kriteria?" data-confirm="Yakin ingin menghapus kriteria {{ $item->nama_kriteria }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm px-3">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Data kriteria belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection