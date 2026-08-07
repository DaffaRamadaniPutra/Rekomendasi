@extends('layouts.admin.app')

@section('title', 'Perhitungan TOPSIS')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Hasil Perhitungan TOPSIS Admin</h4>
            <p class="text-muted">Hasil perhitungan perankingan seluruh alternatif pestisida menggunakan metode TOPSIS dengan bobot kriteria AHP admin.</p>
        </div>
    </div>

    @if(count($ranking) > 0)
        {{-- Alternatif Terbaik --}}
        <div class="card border-0 shadow-sm mb-4 bg-success-subtle">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="fs-1">🏆</div>
                    <div>
                        <h5 class="fw-bold mb-1 text-success">Rekomendasi Utama (Semua Pestisida)</h5>
                        <h3 class="fw-extrabold mb-0" style="font-weight: 800;">{{ $ranking[0]['nama'] }}</h3>
                        <p class="text-muted mb-0">Nilai Preferensi: <strong class="text-success">{{ number_format($ranking[0]['nilai'], 4) }}</strong></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hasil Ranking Final --}}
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
                                <th width="20%">Sasaran Hama/Penyakit</th>
                                <th width="20%">Nilai Preferensi (C)</th>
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
                                    <td>{{ $item['sasaran_hama_penyakit'] }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success px-3 py-2">{{ number_format($item['nilai'], 4) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Belum ada data alternatif atau bobot kriteria. Silakan tambahkan alternatif dan pastikan AHP admin telah dihitung.
        </div>
    @endif

</div>

@endsection