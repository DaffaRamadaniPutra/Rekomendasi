@extends('layouts.admin.app')

@section('title', 'Perhitungan AHP')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Hasil Perhitungan AHP Admin</h4>
            <p class="text-muted">Daftar bobot prioritas kriteria yang saat ini tersimpan di database dan digunakan untuk perhitungan TOPSIS.</p>
        </div>
    </div>

    {{-- Bobot Kriteria --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill me-2"></i>Bobot Prioritas Kriteria</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="10%">No</th>
                            <th width="15%">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="20%">Atribut</th>
                            <th width="20%">Bobot Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bobot as $index => $item)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                <td class="text-center fw-bold">{{ $item->kriteria->kode_kriteria }}</td>
                                <td>{{ $item->kriteria->nama_kriteria }}</td>
                                <td class="text-center">
                                    @if($item->kriteria->atribut == 'benefit')
                                        <span class="badge bg-success">Benefit</span>
                                    @else
                                        <span class="badge bg-danger">Cost</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success px-3 py-2 fs-6">
                                        {{ number_format($item->bobot, 4) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Data bobot kriteria belum tersedia. Silakan lakukan perbandingan kriteria terlebih dahulu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Total Bobot --}}
    @if($bobot->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-patch-check me-2"></i>Validasi Bobot</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <tr>
                        <th width="30%" class="bg-light">Total Penjumlahan Bobot</th>
                        <td class="fw-bold text-success fs-5">
                            {{ number_format($bobot->sum('bobot'), 4) }}
                        </td>
                    </tr>
                </table>
                <p class="text-muted small mt-2 mb-0"><i class="bi bi-info-circle-fill"></i> Total penjumlahan seluruh kriteria harus bernilai mendekati atau sama dengan <strong>1.0000</strong> (100%).</p>
            </div>
        </div>
    @endif

    {{-- Action Buttons --}}
    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('ahp.admin') }}" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
            <i class="bi bi-pencil-square me-1"></i> Sesuaikan Perbandingan AHP
        </a>
    </div>

</div>

@endsection