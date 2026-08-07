@extends('layouts.admin.app')

@section('title', 'Rekomendasi Objektif (Admin)')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Rekomendasi Objektif (Admin)</h4>
            <p class="text-muted">
                Detail lengkap perhitungan AHP-TOPSIS berdasarkan bobot kriteria admin dan matriks keputusan.
            </p>
        </div>
    </div>

    {{-- Filter Sasaran --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filter Sasaran Hama / Penyakit</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('rekomendasi.objektif.admin') }}" method="GET" class="row align-items-end g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Pilih Sasaran Hama / Penyakit</label>
                    <select name="sasaran" class="form-select border-success-subtle" required>
                        <option value="">-- Pilih Sasaran --</option>
                        @foreach($sasarans as $s)
                            <option value="{{ $s }}" {{ ($selectedSasaran == $s) ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success fw-bold flex-grow-1">
                            <i class="bi bi-search me-1"></i> Hitung & Tampilkan
                        </button>
                        @if($selectedSasaran)
                            <a href="{{ route('rekomendasi.objektif.admin') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedSasaran && count($ranking) > 0)

    {{-- Rekomendasi Terbaik --}}
    <div class="card border-0 shadow-sm mb-4 bg-success-subtle">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-1">🏆</div>
                <div>
                    <h5 class="fw-bold mb-1 text-success">Rekomendasi Pestisida Terbaik</h5>
                    <h3 class="fw-extrabold mb-0" style="font-weight: 800;">{{ $ranking[0]['nama'] }}</h3>
                    <p class="text-muted mb-0">Nilai Preferensi: <strong class="text-success">{{ number_format($ranking[0]['nilai'], 4) }}</strong></p>
                </div>
            </div>
        </div>
    </div>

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
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Langkah 3: Matriks Ternormalisasi Terbobot (V)</h6>
        </div>
        <div class="card-body">
            <p class="text-muted small">V = R × W (matriks ternormalisasi dikalikan bobot prioritas AHP)</p>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="bg-light text-start">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th>{{ $k->kode_kriteria }} <br><small class="text-muted">(W={{ number_format($bobotKriterias[$k->id] ?? 0, 4) }})</small></th>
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

    {{-- 4. Solusi Ideal Positif & Negatif --}}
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
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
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

    {{-- 6. Hasil Ranking Final --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2"></i>Hasil Ranking Akhir</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="10%">Ranking</th>
                            <th width="12%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th>Sasaran</th>
                            <th>Produsen</th>
                            <th>Dosis</th>
                            <th width="15%">Nilai Preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $index => $item)
                            <tr class="{{ $index == 0 ? 'table-success' : '' }}">
                                <td class="text-center fw-bold">
                                    @if($index == 0) 🥇
                                    @elseif($index == 1) 🥈
                                    @elseif($index == 2) 🥉
                                    @else {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="text-center fw-bold">{{ $item['kode'] }}</td>
                                <td><strong>{{ $item['nama'] }}</strong></td>
                                <td class="small">{{ $item['sasaran_hama_penyakit'] ?? '-' }}</td>
                                <td>{{ $item['produsen'] ?? '-' }}</td>
                                <td>{{ $item['dosis'] ?? '-' }} {{ $item['satuan'] ?? '' }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $index == 0 ? 'bg-success' : 'bg-secondary' }} px-3 py-2">{{ number_format($item['nilai'], 4) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @elseif($selectedSasaran)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>Tidak ada alternatif pestisida yang sesuai dengan sasaran hama/penyakit terpilih.
        </div>
    @else
        <div class="card border-0 shadow-sm p-5 text-center">
            <div class="fs-1 text-muted mb-3"><i class="bi bi-info-circle"></i></div>
            <h5 class="fw-bold">Pilih Sasaran Terlebih Dahulu</h5>
            <p class="text-muted mb-0">Gunakan filter di atas untuk memilih sasaran hama/penyakit, lalu sistem akan menampilkan detail perhitungan TOPSIS.</p>
        </div>
    @endif

</div>

@endsection
