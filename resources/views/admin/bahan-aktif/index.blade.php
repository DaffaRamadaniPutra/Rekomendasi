@extends('layouts.admin.app')

@section('title', 'Data Bahan Aktif')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Master Data Bahan Aktif Pestisida</h4>
            <p class="text-muted mb-0">Kelola data bahan aktif kimiawi atau hayati yang terkandung dalam formulasi pestisida.</p>
        </div>
        <a href="{{ route('bahan-aktif.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah Bahan Aktif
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
            <h6 class="mb-0 fw-bold"><i class="bi bi-capsule me-2"></i>Daftar Bahan Aktif ({{ $bahanAktifs->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="6%" class="text-center">No</th>
                            <th width="12%" class="text-center">Kode</th>
                            <th width="24%">Nama Bahan Aktif</th>
                            <th>Keterangan / Golongan Kimia</th>
                            <th width="15%" class="text-center">Produk Pestisida</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bahanAktifs as $index => $item)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                <td class="text-center fw-bold">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                        {{ $item->kode_bahan_aktif ?? 'BA' . ($index + 1) }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->nama_bahan_aktif }}</strong>
                                </td>
                                <td class="small text-muted" style="line-height: 1.5;">
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success px-3 py-1 border border-success-subtle">
                                        {{ $item->alternatifs_count ?? 0 }} Produk
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('bahan-aktif.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('bahan-aktif.destroy', $item->id) }}" method="POST" class="form-delete" data-title="Hapus Bahan Aktif?" data-confirm="Apakah Anda yakin ingin menghapus bahan aktif {{ $item->nama_bahan_aktif }}?">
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data bahan aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
