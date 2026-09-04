@extends('layouts.admin.app')

@section('title', 'Data Hama & Penyakit (OPT)')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Master Data Organisme Pengganggu Tanaman (OPT)</h4>
            <p class="text-muted mb-0">Kelola data Hama dan Penyakit tanaman padi beserta deskripsi gejalanya.</p>
        </div>
        <a href="{{ route('opt.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah OPT Baru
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
            <h6 class="mb-0 fw-bold"><i class="bi bi-bug-fill me-2"></i>Daftar Hama & Penyakit Padi ({{ $opts->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="6%" class="text-center">No</th>
                            <th width="10%" class="text-center">Kode</th>
                            <th width="20%">Nama OPT</th>
                            <th width="12%" class="text-center">Jenis</th>
                            <th>Deskripsi / Gejala Serangan</th>
                            <th width="14%" class="text-center">Terkait Pestisida</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($opts as $index => $item)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                <td class="text-center fw-bold">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                        {{ $item->kode_opt }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->nama_opt }}</strong>
                                </td>
                                <td class="text-center">
                                    @if($item->jenis_opt === 'Hama')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1">
                                            <i class="bi bi-bug-fill me-1"></i>Hama
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-3 py-1">
                                            <i class="bi bi-virus me-1"></i>Penyakit
                                        </span>
                                    @endif
                                </td>
                                <td class="small text-muted" style="line-height: 1.5;">
                                    {{ $item->deskripsi ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('pestisida-opt.index', ['opt_id' => $item->id]) }}" class="badge bg-success-subtle text-success text-decoration-none px-3 py-1 border border-success-subtle">
                                        {{ $item->alternatifs_count ?? 0 }} Pestisida
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('opt.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('opt.destroy', $item->id) }}" method="POST" class="form-delete" data-title="Hapus Data OPT?" data-confirm="Apakah Anda yakin ingin menghapus OPT {{ $item->nama_opt }}?">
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
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data OPT.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
