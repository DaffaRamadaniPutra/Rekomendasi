@extends('layouts.app')

@section('title', 'Rekomendasi Objektif')

@section('content')

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Rekomendasi Objektif</span>
            <h2 class="fw-bold text-success-custom">Rekomendasi Pestisida Terbaik</h2>
            <p class="text-muted">
                Hasil rekomendasi pestisida berdasarkan penilaian pakar BPP Kecamatan Mandirancan menggunakan metode AHP-TOPSIS.
                @if(isset($selectedSasaran))
                    <br>Sasaran Hama/Penyakit: <strong class="text-success">{{ $selectedSasaran }}</strong>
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
    <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-1">🏆</div>
                <div>
                    <h6 class="fw-bold text-success mb-1">Pestisida Terbaik untuk {{ $selectedSasaran }}</h6>
                    <h3 class="fw-extrabold mb-1" style="font-weight: 800; color: #1b5e20;">{{ $ranking[0]['nama'] }}</h3>
                    <p class="mb-0 text-muted">
                        Kode: <strong>{{ $ranking[0]['kode'] }}</strong> &bull;
                        Produsen: <strong>{{ $ranking[0]['produsen'] ?? '-' }}</strong> &bull;
                        Dosis: <strong>{{ $ranking[0]['dosis'] ?? '-' }} {{ $ranking[0]['satuan'] ?? '' }}</strong> &bull;
                        Nilai Preferensi: <span class="badge bg-success px-3 py-2">{{ number_format($ranking[0]['nilai'], 4) }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Ranking --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2"></i>Perankingan Pestisida</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="8%">Ranking</th>
                            <th width="10%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th>Bahan Aktif</th>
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
                                <td class="small">{{ $item['bahan_aktif'] ?? '-' }}</td>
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

    {{-- Info Penjelasan --}}
    <div class="card border-0 shadow-sm mb-4 bg-light">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="fs-3 text-success"><i class="bi bi-info-circle-fill"></i></div>
                <div>
                    <h6 class="fw-bold mb-1">Bagaimana Hasil Ini Dihitung?</h6>
                    <p class="text-muted mb-2">
                        Rekomendasi ini dihitung secara <strong>objektif</strong> berdasarkan bobot kriteria yang telah ditetapkan oleh pakar penyuluh pertanian BPP Kecamatan Mandirancan menggunakan metode <strong>AHP (Analytical Hierarchy Process)</strong>. Perankingan alternatif pestisida kemudian dihitung menggunakan metode <strong>TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</strong>.
                    </p>
                    <p class="text-muted mb-0 small">
                        Pestisida dengan <strong>Nilai Preferensi (C)</strong> tertinggi menunjukkan kedekatan terbesar terhadap solusi ideal positif dan jarak terjauh dari solusi ideal negatif.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="card border-0 shadow-sm p-5 text-center">
            <div class="fs-1 text-muted mb-3"><i class="bi bi-info-circle"></i></div>
            <h5 class="fw-bold">Belum Ada Data Rekomendasi</h5>
            <p class="text-muted mb-0">Silakan pilih sasaran hama/penyakit terlebih dahulu dan pastikan data nilai alternatif sudah tersedia.</p>
        </div>
    @endif

    {{-- Navigasi --}}
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>

</div>

@endsection