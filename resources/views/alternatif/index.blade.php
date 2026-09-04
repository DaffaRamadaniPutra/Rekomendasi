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
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam-fill me-2"></i>Daftar Pestisida Padi ({{ $alternatif->count() }})</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="4%">No</th>
                            <th width="6%">Kode</th>
                            <th width="14%" class="text-start">Nama Pestisida</th>
                            <th width="8%">Jenis</th>
                            <th class="text-start">Bahan Aktif</th>
                            <th width="18%" class="text-start">Sasaran Hama/Penyakit</th>
                            <th>Produsen</th>
                            <th>Dosis</th>
                            <th width="12%">Harga & Kemasan</th>
                            <th width="8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alternatif as $item)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="text-center fw-bold">
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                        {{ $item->kode_alternatif }}
                                    </span>
                                </td>
                                <td class="text-start">
                                    <strong class="text-dark">{{ $item->nama_pestisida }}</strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $item->jenis_pestisida }}</span>
                                </td>
                                <td class="text-start small">
                                    {{ $item->bahan_aktif }}
                                </td>
                                <td class="text-start">
                                    @if($item->opts && $item->opts->isNotEmpty())
                                        @foreach($item->opts as $optItem)
                                            <span class="badge {{ $optItem->jenis_opt == 'Hama' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-dark' }} me-1 mb-1" style="font-size: 0.7rem;">
                                                {{ $optItem->nama_opt }}
                                            </span>
                                        @endforeach
                                    @else
                                        @php
                                            $sasarans = explode(',', $item->sasaran_hama_penyakit);
                                        @endphp
                                        @foreach($sasarans as $s)
                                            <span class="badge bg-success-subtle text-success me-1 mb-1" style="font-size: 0.7rem;">{{ trim($s) }}</span>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="text-center small">{{ $item->produsen }}</td>
                                <td class="text-center small">{{ $item->dosis }} {{ $item->satuan }}</td>
                                <td class="text-center">
                                    @if($item->harga)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">
                                            Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </span>
                                        @if($item->ukuran_kemasan && $item->satuan_kemasan)
                                            <small class="d-block text-muted" style="font-size: 0.75rem;">
                                                {{ $item->ukuran_kemasan }} {{ $item->satuan_kemasan }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-muted border">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('alternatif.edit', $item->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('alternatif.destroy', $item->id) }}" method="POST" style="display:inline-block" class="form-delete" data-title="Hapus Pestisida?" data-confirm="Yakin ingin menghapus pestisida {{ $item->nama_pestisida }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">Data alternatif pestisida belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection