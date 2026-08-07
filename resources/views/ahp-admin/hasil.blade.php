@extends('layouts.admin.app')

@section('title', 'Hasil Perhitungan AHP')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Hasil Perhitungan AHP Admin</h4>
            <p class="text-muted">Berikut adalah langkah-langkah perhitungan AHP beserta uji konsistensi matriks perbandingan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 1. Matriks Perbandingan Berpasangan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3 me-2"></i>Matriks Perbandingan Berpasangan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light"></th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k1)
                            <tr>
                                <th class="bg-light text-start">{{ $k1->kode_kriteria }}</th>
                                @foreach($kriteria as $j => $k2)
                                    <td>{{ number_format($matriks[$i][$j], 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr class="table-warning fw-bold">
                            <th class="text-start">Jumlah Kolom</th>
                            @foreach($colSums as $sum)
                                <td>{{ number_format($sum, 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 2. Matriks Normalisasi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Matriks Normalisasi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light"></th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }}</th>
                            @endforeach
                            <th class="bg-success text-white">Bobot (W)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k1)
                            <tr>
                                <th class="bg-light text-start">{{ $k1->kode_kriteria }}</th>
                                @foreach($kriteria as $j => $k2)
                                    <td>{{ number_format($normalisasi[$i][$j], 4) }}</td>
                                @endforeach
                                <td class="fw-bold text-success">{{ number_format($bobot[$i], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3. Bobot Prioritas --}}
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
                            <th width="15%">Atribut</th>
                            <th width="20%">Bobot Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria as $i => $k)
                            <tr>
                                <td class="text-center fw-bold text-muted">{{ $i + 1 }}</td>
                                <td class="text-center fw-bold">{{ $k->kode_kriteria }}</td>
                                <td>{{ $k->nama_kriteria }}</td>
                                <td class="text-center">
                                    @if($k->atribut == 'benefit')
                                        <span class="badge bg-success">Benefit</span>
                                    @else
                                        <span class="badge bg-danger">Cost</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-success">{{ number_format($bobot[$i], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. Uji Konsistensi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header py-3 {{ $isConsistent ? 'bg-success' : 'bg-danger' }} text-white">
            <h6 class="mb-0 fw-bold">
                <i class="bi {{ $isConsistent ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }} me-2"></i>
                Uji Konsistensi (CR)
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center p-3 border-0 bg-light">
                        <h6 class="text-muted small mb-1">Consistency Index (CI)</h6>
                        <h3 class="fw-bold mb-0">{{ number_format($ci, 4) }}</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 border-0 bg-light">
                        <h6 class="text-muted small mb-1">Consistency Ratio (CR)</h6>
                        <h3 class="fw-bold mb-0 {{ $isConsistent ? 'text-success' : 'text-danger' }}">{{ number_format($cr, 4) }}</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center p-3 border-0 {{ $isConsistent ? 'bg-success-subtle' : 'bg-danger-subtle' }}">
                        <h6 class="text-muted small mb-1">Status</h6>
                        @if($isConsistent)
                            <h3 class="fw-bold mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Konsisten</h3>
                        @else
                            <h3 class="fw-bold mb-0 text-danger"><i class="bi bi-x-circle-fill"></i> Tidak Konsisten</h3>
                        @endif
                    </div>
                </div>
            </div>
            <p class="text-muted small mt-3 mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Matriks dianggap konsisten jika Consistency Ratio (CR) < 0.1.
                @if(!$isConsistent)
                    <strong class="text-danger">Bobot tidak disimpan ke database karena matriks belum konsisten.</strong>
                @else
                    <strong class="text-success">Bobot prioritas telah berhasil disimpan ke database.</strong>
                @endif
            </p>
        </div>
    </div>

    {{-- Tombol Navigasi --}}
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('ahp.admin') }}" class="btn btn-outline-success px-4 py-2 fw-bold">
            <i class="bi bi-pencil-square me-1"></i> Edit Perbandingan
        </a>
        <a href="{{ route('rekomendasi.objektif') }}" class="btn btn-success px-4 py-2 fw-bold">
            <i class="bi bi-calculator me-1"></i> Lihat Rekomendasi TOPSIS
        </a>
    </div>

</div>

@endsection