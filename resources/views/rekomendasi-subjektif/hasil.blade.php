@extends('layouts.app')

@section('title', 'Hasil Rekomendasi Subjektif')

@section('content')

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-bold mb-2">Rekomendasi Subjektif</span>
            <h2 class="fw-bold text-success-custom">Hasil Analisis AHP-TOPSIS (User)</h2>
            <p class="text-muted">
                Perangkingan pestisida berdasarkan bobot kriteria preferensi Anda (AHP User) dan perhitungan TOPSIS.
                @if(isset($selectedSasaran))
                    Sasaran: <strong class="text-success">{{ $selectedSasaran }}</strong>
                @endif
            </p>
        </div>
    </div>

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(count($ranking) > 0)

    {{-- Rekomendasi Terbaik --}}
    <div class="card border-0 shadow-sm mb-4 bg-warning-subtle">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-1">🏆</div>
                <div>
                    <h5 class="fw-bold mb-1 text-warning">Rekomendasi Terbaik Untuk Anda</h5>
                    <h3 class="fw-extrabold mb-0" style="font-weight: 800;">{{ $ranking[0]['nama'] }}</h3>
                    <p class="text-muted mb-0">Nilai Preferensi: <strong class="text-success">{{ number_format($ranking[0]['nilai'], 4) }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    {{-- AHP User Details --}}
    @if(isset($ahpUserDetails))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-warning text-dark py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill me-2"></i>Bobot Kriteria Anda (AHP User)</h6>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="card text-center p-3 border-0 bg-light">
                        <h6 class="text-muted small mb-1">Consistency Index (CI)</h6>
                        <h4 class="fw-bold mb-0">{{ number_format($ahpUserDetails['ci'] ?? 0, 4) }}</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-center p-3 border-0 {{ ($ahpUserDetails['is_consistent'] ?? false) ? 'bg-success-subtle' : 'bg-danger-subtle' }}">
                        <h6 class="text-muted small mb-1">Consistency Ratio (CR)</h6>
                        <h4 class="fw-bold mb-0 {{ ($ahpUserDetails['is_consistent'] ?? false) ? 'text-success' : 'text-danger' }}">
                            {{ number_format($ahpUserDetails['cr'] ?? 0, 4) }}
                            @if($ahpUserDetails['is_consistent'] ?? false)
                                <i class="bi bi-check-circle-fill"></i>
                            @else
                                <i class="bi bi-x-circle-fill"></i>
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Kode</th>
                            <th>Kriteria</th>
                            <th>Bobot User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($bobotUser))
                            @foreach($bobotUser as $kId => $w)
                                @php $krit = $kriteria->firstWhere('id', $kId); @endphp
                                @if($krit)
                                <tr>
                                    <td class="text-center fw-bold">{{ $krit->kode_kriteria }}</td>
                                    <td>{{ $krit->nama_kriteria }}</td>
                                    <td class="text-center fw-bold text-warning">{{ number_format($w, 4) }}</td>
                                </tr>
                                @endif
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 1. Matriks Keputusan (X) --}}
    @if(isset($matrixX))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3 me-2"></i>Langkah 1: Matriks Keputusan (X)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light text-start">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $alt)
                            <tr>
                                <th class="text-start bg-light">{{ $alt->kode_alternatif }}</th>
                                @foreach($kriteria as $k)
                                    <td>{{ number_format($matrixX[$alt->id][$k->id] ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 2. Matriks Ternormalisasi (R) --}}
    @if(isset($matrixR))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Langkah 2: Matriks Ternormalisasi (R)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light text-start">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $alt)
                            <tr>
                                <th class="text-start bg-light">{{ $alt->kode_alternatif }}</th>
                                @foreach($kriteria as $k)
                                    <td>{{ number_format($matrixR[$alt->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 3. Matriks Ternormalisasi Terbobot (V) --}}
    @if(isset($matrixV))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-warning text-dark py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Langkah 3: Matriks Ternormalisasi Terbobot (V)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light text-start">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }} <br><small class="text-muted">(W={{ number_format($bobotUser[$k->id] ?? 0, 4) }})</small></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatif as $alt)
                            <tr>
                                <th class="text-start bg-light">{{ $alt->kode_alternatif }}</th>
                                @foreach($kriteria as $k)
                                    <td>{{ number_format($matrixV[$alt->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 4. Solusi Ideal --}}
    @if(isset($idealPositive) && isset($idealNegative))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-arrows-collapse me-2"></i>Langkah 4: Solusi Ideal Positif (A⁺) dan Negatif (A⁻)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light text-start">Solusi Ideal</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }} <br><small class="text-muted">({{ $k->atribut }})</small></th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-success">
                            <th class="text-start">A⁺ (Positif)</th>
                            @foreach($kriteria as $k)
                                <td class="fw-bold">{{ number_format($idealPositive[$k->id] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                        <tr class="table-danger">
                            <th class="text-start">A⁻ (Negatif)</th>
                            @foreach($kriteria as $k)
                                <td class="fw-bold">{{ number_format($idealNegative[$k->id] ?? 0, 4) }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 5. Jarak & Nilai Preferensi --}}
    @if(isset($ranking))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-warning text-dark py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-rulers me-2"></i>Langkah 5: Jarak Solusi Ideal & Nilai Preferensi (C)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="8%">No</th>
                            <th width="12%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th width="14%">D⁺</th>
                            <th width="14%">D⁻</th>
                            <th width="14%">Nilai Preferensi (C)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $i => $r)
                            <tr>
                                <td class="fw-bold text-muted">{{ $i + 1 }}</td>
                                <td class="fw-bold">{{ $r['kode'] }}</td>
                                <td class="text-start">{{ $r['nama'] }}</td>
                                <td>{{ number_format($r['d_plus'], 4) }}</td>
                                <td>{{ number_format($r['d_min'], 4) }}</td>
                                <td class="fw-bold text-success">{{ number_format($r['nilai'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- 6. Hasil Ranking Final --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2"></i>Hasil Ranking Akhir (Subjektif)</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="10%">Ranking</th>
                            <th width="12%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th width="20%">Nilai Preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ranking as $index => $item)
                            <tr class="{{ $index == 0 ? 'table-warning' : '' }}">
                                <td class="text-center fw-bold">
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @elseif($index == 2) 🥉
                                    @else {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="text-center fw-bold">{{ $item['kode'] }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td class="text-center">
                                    <span class="badge bg-warning text-dark px-3 py-2">{{ number_format($item['nilai'], 4) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada hasil rekomendasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Belum ada data rekomendasi. Silakan isi perbandingan kriteria terlebih dahulu.
        </div>
    @endif

    {{-- Navigasi --}}
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('ahp.user') }}" class="btn btn-outline-warning px-4 py-2">
            <i class="bi bi-pencil-square me-1"></i> Ubah Perbandingan
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>

</div>

@endsection