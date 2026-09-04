@extends('layouts.admin.app')

@section('title', 'Relasi Pestisida - OPT')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Relasi Pestisida ↔ Sasaran OPT</h4>
            <p class="text-muted mb-0">Kelola pemetaan kecocokan produk pestisida terhadap organisme pengganggu tanaman (hama & penyakit).</p>
        </div>
        <a href="{{ route('pestisida-opt.create') }}" class="btn btn-success fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah Relasi Pestisida - OPT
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

    {{-- Filter Pestisida / OPT --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('pestisida-opt.index') }}" method="GET" class="row align-items-center g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-1">Filter Pestisida:</label>
                    <select name="alternatif_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Produk Pestisida --</option>
                        @foreach($alternatifs as $alt)
                            <option value="{{ $alt->id }}" {{ $selectedAlternatifId == $alt->id ? 'selected' : '' }}>
                                {{ $alt->kode_alternatif }} - {{ $alt->nama_pestisida }} ({{ $alt->jenis_pestisida }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold small text-muted text-uppercase mb-1">Filter Sasaran OPT:</label>
                    <select name="opt_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Hama & Penyakit --</option>
                        @foreach($opts as $opt)
                            <option value="{{ $opt->id }}" {{ $selectedOptId == $opt->id ? 'selected' : '' }}>
                                [{{ $opt->jenis_opt }}] {{ $opt->kode_opt }} - {{ $opt->nama_opt }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($selectedAlternatifId || $selectedOptId)
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('pestisida-opt.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-link-45deg me-2"></i>Daftar Pemetaan Pestisida ↔ OPT ({{ $relations->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="6%" class="text-center">No</th>
                            <th width="22%">Nama Pestisida</th>
                            <th width="20%">Bahan Aktif</th>
                            <th width="22%">Sasaran OPT</th>
                            <th>Keterangan Dosis/Aplikasi</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($relations as $index => $item)
                            <tr>
                                <td class="text-center text-muted fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <strong class="text-dark">{{ $item->alternatif->nama_pestisida ?? '-' }}</strong>
                                    <small class="text-muted d-block">
                                        {{ $item->alternatif->kode_alternatif ?? '' }} &bull; {{ $item->alternatif->jenis_pestisida ?? '' }}
                                        @if(!empty($item->alternatif->harga))
                                            &bull; <strong class="text-success">Rp{{ number_format($item->alternatif->harga, 0, ',', '.') }}</strong>
                                        @endif
                                    </small>
                                </td>
                                <td class="small text-muted">
                                    {{ $item->alternatif->bahan_aktif ?? '-' }}
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $item->opt->nama_opt ?? '-' }}</strong>
                                    <span class="badge {{ ($item->opt->jenis_opt ?? '') == 'Hama' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-dark' }} border ms-1">
                                        {{ $item->opt->jenis_opt ?? '' }}
                                    </span>
                                </td>
                                <td class="small text-muted" style="line-height: 1.4;">
                                    {{ $item->keterangan ?? ($item->alternatif->dosis . ' ' . $item->alternatif->satuan) }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('pestisida-opt.destroy', $item->id) }}" method="POST" class="form-delete" data-title="Hapus Relasi Pestisida-OPT?" data-confirm="Hapus relasi sasaran pestisida ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Relasi">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data relasi Pestisida - OPT.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
