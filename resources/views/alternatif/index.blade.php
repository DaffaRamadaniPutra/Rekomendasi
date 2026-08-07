@extends('layouts.admin.app')

@section('title', 'Data Alternatif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Data Alternatif Pestisida</h4>
            <p class="text-muted mb-0">Kelola alternatif produk pestisida padi beserta karakteristiknya.</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('alternatif.create') }}" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Alternatif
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
            <h6 class="mb-0 fw-bold"><i class="bi bi-shield-fill-check me-2"></i>Daftar Pestisida Padi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="8%">Kode</th>
                            <th width="15%">Nama Pestisida</th>
                            <th width="12%">Jenis</th>
                            <th>Bahan Aktif</th>
                            <th width="20%">Sasaran Hama/Penyakit</th>
                            <th>Produsen</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alternatif as $item)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="text-center fw-bold">{{ $item->kode_alternatif }}</td>
                                <td><strong>{{ $item->nama_pestisida }}</strong></td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-dark">{{ $item->jenis_pestisida }}</span>
                                </td>
                                <td><small>{{ $item->bahan_aktif }}</small></td>
                                <td>
                                    @php
                                        $sasarans = explode(',', $item->sasaran_hama_penyakit);
                                    @endphp
                                    @foreach($sasarans as $s)
                                        <span class="badge bg-success-subtle text-success me-1 mb-1">{{ trim($s) }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $item->produsen }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('alternatif.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('alternatif.destroy', $item->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Yakin ingin menghapus pestisida ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Data alternatif pestisida belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection