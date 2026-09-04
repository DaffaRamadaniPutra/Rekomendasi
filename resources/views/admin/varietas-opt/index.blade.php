@extends('layouts.admin.app')

@section('title', 'Relasi Varietas - OPT')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Relasi Varietas Padi ↔ OPT</h4>
            <p class="text-muted mb-0">Kelola pemetaan ketahanan atau kerentanan masing-masing varietas padi terhadap hama dan penyakit.</p>
        </div>
        <a href="{{ route('varietas-opt.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah Relasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Filter Varietas --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('varietas-opt.index') }}" method="GET" class="row align-items-center g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-1">Filter Berdasarkan Varietas Padi:</label>
                    <select name="varietas_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Tampilkan Semua Varietas Padi --</option>
                        @foreach($varietasList as $v)
                            <option value="{{ $v->id }}" {{ $selectedVarietasId == $v->id ? 'selected' : '' }}>
                                {{ $v->kode_varietas }} - {{ $v->nama_varietas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($selectedVarietasId)
                    <div class="col-md-3 d-flex align-items-end">
                        <a href="{{ route('varietas-opt.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-diagram-3-fill me-2"></i>Daftar Pemetaan Varietas - OPT ({{ $relations->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="6%" class="text-center">No</th>
                            <th width="18%">Varietas Padi</th>
                            <th width="20%">Sasaran OPT</th>
                            <th width="14%" class="text-center">Status Hubungan</th>
                            <th>Keterangan / Deskripsi Khusus</th>
                            <th width="15%">Sumber Referensi</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($relations as $index => $item)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <strong class="text-dark">{{ $item->varietasPadi->nama_varietas ?? '-' }}</strong>
                                    <small class="text-muted d-block">{{ $item->varietasPadi->kode_varietas ?? '' }}</small>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->opt->nama_opt ?? '-' }}</strong>
                                    <span class="badge bg-light text-secondary border ms-1">{{ $item->opt->jenis_opt ?? '' }}</span>
                                </td>
                                <td class="text-center">
                                    @php
                                        $statusClass = match(strtolower($item->status)) {
                                            'tahan' => 'bg-success text-white',
                                            'agak tahan' => 'bg-info text-white',
                                            'rentan' => 'bg-danger text-white',
                                            default => 'bg-warning text-dark'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} px-3 py-1">
                                        {{ ucwords($item->status) }}
                                    </span>
                                </td>
                                <td class="small text-muted" style="line-height: 1.4;">
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                                <td class="small text-muted">
                                    {{ $item->sumber_referensi ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('varietas-opt.edit', $item->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <form action="{{ route('varietas-opt.destroy', $item->id) }}" method="POST" class="form-delete" data-title="Hapus Relasi Varietas-OPT?" data-confirm="Apakah Anda yakin ingin menghapus relasi ini?">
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
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data relasi Varietas - OPT.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
