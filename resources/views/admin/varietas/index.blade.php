@extends('layouts.admin.app')

@section('title', 'Data Varietas Padi')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Master Data Varietas Padi</h4>
            <p class="text-muted mb-0">Kelola master varietas padi unggul dan deskripsi ketahanan terhadap hama/penyakit.</p>
        </div>
        <a href="{{ route('varietas.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah Varietas Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-flower1 me-2"></i>Daftar Varietas Padi ({{ $varietas->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="8%" class="text-center">No</th>
                            <th width="12%" class="text-center">Kode</th>
                            <th width="22%">Nama Varietas</th>
                            <th>Keterangan / Deskripsi Agronomi</th>
                            <th width="12%" class="text-center">Relasi OPT</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($varietas as $index => $item)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                <td class="text-center fw-bold">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        {{ $item->kode_varietas }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->nama_varietas }}</strong>
                                </td>
                                <td class="small text-muted" style="line-height: 1.5;">
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('varietas-opt.index', ['varietas_id' => $item->id]) }}" class="badge bg-secondary text-white text-decoration-none px-3 py-2">
                                        {{ $item->opts_count ?? 0 }} OPT
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('varietas.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('varietas.destroy', $item->id) }}" method="POST" class="form-delete" data-title="Hapus Varietas Padi?" data-confirm="Apakah Anda yakin ingin menghapus varietas {{ $item->nama_varietas }}? Relasi OPT terkait juga akan terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data varietas padi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
