@extends('layouts.app')

@section('title', 'Hasil Rekomendasi Subjektif')

@section('content')

<div class="container py-4">

    {{-- Breadcrumb & Judul --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-warning-subtle text-dark px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-sliders me-1"></i>Rekomendasi Subjektif (AHP Petani Mandiri)
            </span>
            <h2 class="fw-bold text-success-custom">Hasil Analisis AHP-TOPSIS Mandiri</h2>
            <p class="text-muted">
                Perangkingan alternatif pestisida yang disesuaikan secara khusus dengan bobot kepentingan kriteria yang Anda tentukan sendiri.
            </p>

            {{-- Metadata Box --}}
            @if(isset($varietas) && isset($opt))
                <div class="p-3 bg-light rounded-4 border border-warning-subtle d-flex flex-wrap gap-4 align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Varietas Padi</small>
                        <strong class="text-dark fs-5"><i class="bi bi-flower1 text-success me-1"></i>{{ $varietas->nama_varietas }}</strong>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Sasaran OPT</small>
                        <strong class="text-dark fs-5"><i class="bi bi-bug-fill text-danger me-1"></i>{{ $opt->nama_opt }} <span class="badge bg-secondary-subtle text-secondary fs-6">{{ $opt->jenis_opt }}</span></strong>
                    </div>
                    <div>
                        <a href="{{ route('ahp.user') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold">
                            <i class="bi bi-pencil-square me-1"></i>Ubah Perbandingan Kriteria
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 shadow-sm p-4 mb-4" role="alert">
            <div class="d-flex gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                <div>
                    <h6 class="fw-bold mb-1">Pemberitahuan Konsistensi AHP</h6>
                    <p class="mb-0 small">{{ session('warning') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm p-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(isset($warning) && $warning)
        <div class="alert alert-warning rounded-4 border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold"><i class="bi bi-exclamation-circle me-2"></i>Pemberitahuan</h6>
            <p class="mb-0 small">{{ $warning }}</p>
        </div>
    @endif

    @if(count($ranking) > 0)

    {{-- Kartu Rekomendasi Utama Subjektif (Juara 1) --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-radius: 20px; border-left: 6px solid #f59e0b !important;">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark px-3 py-1 fw-bold fs-6">
                            🏆 REKOMENDASI UTAMA UNTUK ANDA
                        </span>
                        <span class="badge bg-white text-dark border px-3 py-1">
                            {{ $ranking[0]['kode'] }}
                        </span>
                    </div>
                    <h2 class="fw-extrabold text-dark mb-2" style="font-weight: 800;">
                        {{ $ranking[0]['nama'] }}
                    </h2>
                    <p class="text-muted mb-3" style="font-size: 1.05rem;">
                        <strong>Bahan Aktif:</strong> <span class="text-dark">{{ $ranking[0]['bahan_aktif'] ?? '-' }}</span>
                    </p>
                    <div class="d-flex flex-wrap gap-3 text-secondary small">
                        <div><i class="bi bi-building me-1"></i>Produsen: <strong>{{ $ranking[0]['produsen'] ?? '-' }}</strong></div>
                        <div><i class="bi bi-droplet-half me-1"></i>Dosis: <strong>{{ $ranking[0]['dosis'] ?? '-' }} {{ $ranking[0]['satuan'] ?? '' }}</strong></div>
                        <div><i class="bi bi-tag me-1"></i>Jenis: <strong>{{ $ranking[0]['jenis_pestisida'] ?? '-' }}</strong></div>
                        @if(!empty($ranking[0]['harga']))
                            <div><i class="bi bi-cash-stack me-1 text-success"></i>Harga: <strong class="text-success">Rp{{ number_format($ranking[0]['harga'], 0, ',', '.') }}</strong> {{ !empty($ranking[0]['ukuran_kemasan']) ? '('.$ranking[0]['ukuran_kemasan'].' '.$ranking[0]['satuan_kemasan'].')' : '' }}</div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <div class="p-3 bg-white rounded-4 shadow-sm d-inline-block text-center" style="min-width: 180px;">
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 1px;">Nilai Preferensi (C)</small>
                        <span class="display-6 fw-extrabold text-warning" style="font-weight: 800; color: #b45309 !important;">
                            {{ number_format($ranking[0]['nilai'], 4) }}
                        </span>
                        <small class="text-muted d-block mt-1">Skor Subjektif Terpilih</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bobot Kriteria AHP User --}}
    @if(isset($ahpUserDetails))
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-warning text-dark py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill"></i>
                Bobot Kriteria Hasil Perhitungan AHP Mandiri Anda
            </h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card text-center p-3 border-0 bg-light rounded-4">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Consistency Index (CI)</small>
                        <h4 class="fw-bold mb-0 text-dark">{{ number_format($ahpUserDetails['ci'] ?? 0, 4) }}</h4>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card text-center p-3 border-0 rounded-4 {{ ($ahpUserDetails['is_consistent'] ?? false) ? 'bg-success-subtle' : 'bg-danger-subtle' }}">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Consistency Ratio (CR)</small>
                        <h4 class="fw-bold mb-0 {{ ($ahpUserDetails['is_consistent'] ?? false) ? 'text-success' : 'text-danger' }}">
                            {{ number_format($ahpUserDetails['cr'] ?? 0, 4) }}
                            @if($ahpUserDetails['is_consistent'] ?? false)
                                <span class="badge bg-success fs-6 ms-1">Konsisten (CR < 0.1)</span>
                            @else
                                <span class="badge bg-danger fs-6 ms-1">Tidak Konsisten (CR &ge; 0.1)</span>
                            @endif
                        </h4>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="12%">Kode</th>
                            <th class="text-start">Kriteria Penilaian</th>
                            <th width="15%">Atribut</th>
                            <th width="20%">Bobot Prioritas Anda (W)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($bobotUser))
                            @foreach($bobotUser as $kId => $w)
                                @php $krit = $kriteria->firstWhere('id', $kId); @endphp
                                @if($krit)
                                <tr>
                                    <td class="text-center fw-bold text-secondary">{{ $krit->kode_kriteria }}</td>
                                    <td class="text-start fw-bold">{{ $krit->nama_kriteria }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $krit->atribut == 'benefit' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-1">
                                            {{ ucfirst($krit->atribut) }}
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold text-warning fs-6" style="color: #b45309 !important;">
                                        {{ number_format($w, 4) }}
                                    </td>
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

    {{-- Tabel Perangkingan Akhir Subjektif --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-dark text-white py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-trophy-fill text-warning"></i>
                    Tabel Perangkingan Subjektif Alternatif Pestisida (TOPSIS)
                </h6>
                <span class="badge bg-warning text-dark fw-bold">{{ count($ranking) }} Pestisida</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="7%">Ranking</th>
                            <th width="8%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th class="text-start">Bahan Aktif</th>
                            <th>Produsen</th>
                            <th>Dosis</th>
                            <th width="14%">Harga & Kemasan</th>
                            <th width="14%">Nilai Preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $index => $item)
                            <tr class="{{ $index == 0 ? 'table-warning bg-opacity-50 fw-bold' : '' }}">
                                <td class="text-center">
                                    @if($index == 0)
                                        <span class="badge bg-warning text-dark fs-6 px-3 py-1">🥇 1</span>
                                    @elseif($index == 1)
                                        <span class="badge bg-secondary-subtle text-secondary fs-6 px-3 py-1">🥈 2</span>
                                    @elseif($index == 2)
                                        <span class="badge bg-danger-subtle text-danger fs-6 px-3 py-1">🥉 3</span>
                                    @else
                                        <span class="badge bg-light text-dark px-3 py-1">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-secondary">{{ $item['kode'] }}</td>
                                <td class="text-start">
                                    <strong>{{ $item['nama'] }}</strong>
                                    <span class="badge bg-light text-muted border ms-1" style="font-size: 0.7rem;">{{ $item['jenis_pestisida'] ?? '' }}</span>
                                </td>
                                <td class="text-start small text-muted">{{ $item['bahan_aktif'] ?? '-' }}</td>
                                <td class="text-center small">{{ $item['produsen'] ?? '-' }}</td>
                                <td class="text-center small">{{ $item['dosis'] ?? '-' }} {{ $item['satuan'] ?? '' }}</td>
                                <td class="text-center">
                                    @if(!empty($item['harga']))
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">
                                            Rp{{ number_format($item['harga'], 0, ',', '.') }}
                                        </span>
                                        @if(!empty($item['ukuran_kemasan']) && !empty($item['satuan_kemasan']))
                                            <small class="d-block text-muted" style="font-size: 0.75rem;">
                                                {{ $item['ukuran_kemasan'] }} {{ $item['satuan_kemasan'] }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-muted border">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $index == 0 ? 'bg-warning text-dark' : 'bg-secondary-subtle text-dark' }} px-3 py-2 fs-6">
                                        {{ number_format($item['nilai'], 4) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @else
        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
            <div class="fs-1 text-muted mb-3"><i class="bi bi-inbox"></i></div>
            <h5 class="fw-bold">Belum Ada Data Rekomendasi</h5>
            <p class="text-muted mb-3">Silakan pilih varietas padi dan sasaran OPT terlebih dahulu, lalu isi kuesioner AHP.</p>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-success px-4 py-2 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    @endif

    {{-- Navigasi Bawah --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('ahp.user') }}" class="btn btn-warning px-4 py-2 fw-bold">
            <i class="bi bi-pencil-square me-1"></i> Sesuaikan Perbandingan AHP Lagi
        </a>
        @if(count($ranking) > 0)
            <a href="{{ route('rekomendasi.subjektif.pdf') }}"
               class="btn btn-danger px-4 py-2 fw-bold d-inline-flex align-items-center gap-2"
               title="Unduh laporan hasil rekomendasi subjektif dalam format PDF">
                <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                Unduh Laporan PDF
            </a>
        @endif
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>

</div>

@endsection