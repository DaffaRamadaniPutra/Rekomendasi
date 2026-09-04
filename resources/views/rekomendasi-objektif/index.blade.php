@extends('layouts.app')

@section('title', 'Rekomendasi Objektif')

@section('content')

<div class="container py-4">

    {{-- Breadcrumb & Judul --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-award-fill me-1"></i>Rekomendasi Objektif (Pakar BPP Mandirancan)
            </span>
            <h2 class="fw-bold text-success-custom">Hasil Rekomendasi Pestisida Terbaik</h2>
            <p class="text-muted">
                Perangkingan pestisida menggunakan pembobotan AHP Pakar Penyuluh BPP Kecamatan Mandirancan dan perangkingan metode TOPSIS.
            </p>

            {{-- Metadata Box --}}
            @if(isset($varietas) && isset($opt))
                <div class="p-3 bg-light rounded-4 border border-success-subtle d-flex flex-wrap gap-4 align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 1px;">Varietas Padi</small>
                        <strong class="text-dark fs-5"><i class="bi bi-flower1 text-success me-1"></i>{{ $varietas->nama_varietas }}</strong>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 1px;">Sasaran OPT</small>
                        <strong class="text-dark fs-5"><i class="bi bi-bug-fill text-danger me-1"></i>{{ $opt->nama_opt }} <span class="badge bg-secondary-subtle text-secondary fs-6">{{ $opt->jenis_opt }}</span></strong>
                    </div>
                    @if(!empty($budgetMax))
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 1px;">Batas Anggaran</small>
                        <strong class="text-success fs-5"><i class="bi bi-wallet2 me-1"></i>Maks. Rp{{ number_format($budgetMax, 0, ',', '.') }}</strong>
                    </div>
                    @endif
                    <div>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-repeat me-1"></i>Ubah Filter / Budget
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(isset($warning) && $warning)
        <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 shadow-sm p-4" role="alert">
            <div class="d-flex gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
                <div>
                    <h6 class="fw-bold mb-1">Pemberitahuan</h6>
                    <p class="mb-2 small">{{ $warning }}</p>
                    @if(!empty($budgetMax))
                        <a href="{{ route('rekomendasi.objektif', ['varietas_id' => $varietas->id ?? '', 'opt_id' => $opt->id ?? '', 'budget_max' => '']) }}" class="btn btn-sm btn-outline-dark rounded-pill">
                            <i class="bi bi-x-circle me-1"></i>Hapus Batas Anggaran & Lihat Semua Pestisida
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(count($ranking) > 0)

    {{-- Kartu Rekomendasi Utama (Juara 1) --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-radius: 20px; border-left: 6px solid #10b981 !important;">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success text-white px-3 py-1 fw-bold fs-6">
                            🏆 REKOMENDASI UTAMA (PERINGKAT 1)
                        </span>
                        <span class="badge bg-white text-success border border-success-subtle px-3 py-1">
                            {{ $ranking[0]['kode'] }}
                        </span>
                    </div>
                    <h2 class="fw-extrabold text-success mb-2" style="font-weight: 800; color: #064e3b !important;">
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
                        <span class="display-6 fw-extrabold text-success" style="font-weight: 800;">
                            {{ number_format($ranking[0]['nilai'], 4) }}
                        </span>
                        <small class="text-muted d-block mt-1">Skor Tertinggi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Perangkingan Lengkap --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-success text-white py-3 px-4" style="background: linear-gradient(135deg, #059669, #10b981) !important;">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-list-ol"></i>
                    Daftar Lengkap Peringkat Rekomendasi Pestisida ({{ count($ranking) }} Alternatif)
                </h6>
                @if(isset($totalTanpaFilter) && $totalTanpaFilter > count($ranking))
                    <span class="badge bg-white text-dark rounded-pill px-3">
                        Difilter dari total {{ $totalTanpaFilter }} pestisida
                    </span>
                @endif
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-secondary small">
                            <th class="text-center py-3" style="width: 70px;">Peringkat</th>
                            <th class="py-3">Kode & Nama Pestisida</th>
                            <th class="py-3">Jenis & Bahan Aktif</th>
                            <th class="py-3">Harga & Kemasan</th>
                            <th class="text-center py-3">D+</th>
                            <th class="text-center py-3">D-</th>
                            <th class="text-center py-3 fw-bold text-dark">Preferensi (C)</th>
                            <th class="text-center py-3" style="width: 140px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ranking as $index => $row)
                            <tr class="{{ $index === 0 ? 'table-success bg-opacity-25 fw-semibold' : '' }}">
                                <td class="text-center">
                                    @if($index === 0)
                                        <span class="badge bg-warning text-dark rounded-circle p-2 fs-6" style="width: 32px; height: 32px;">🥇</span>
                                    @elseif($index === 1)
                                        <span class="badge bg-secondary text-white rounded-circle p-2 fs-6" style="width: 32px; height: 32px;">🥈</span>
                                    @elseif($index === 2)
                                        <span class="badge text-white rounded-circle p-2 fs-6" style="width: 32px; height: 32px; background-color: #cd7f32;">🥉</span>
                                    @else
                                        <span class="badge bg-light text-secondary rounded-circle border p-2" style="width: 32px; height: 32px;">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $row['nama'] }}</div>
                                    <small class="text-muted">{{ $row['kode'] }} &bull; {{ $row['produsen'] ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border mb-1">{{ $row['jenis_pestisida'] ?? '-' }}</span>
                                    <div class="small text-muted text-truncate" style="max-width: 220px;" title="{{ $row['bahan_aktif'] }}">
                                        {{ $row['bahan_aktif'] ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    @if(!empty($row['harga']))
                                        <span class="fw-bold text-success">Rp{{ number_format($row['harga'], 0, ',', '.') }}</span>
                                        @if(!empty($row['ukuran_kemasan']))
                                            <div class="small text-muted">{{ $row['ukuran_kemasan'] }} {{ $row['satuan_kemasan'] }}</div>
                                        @endif
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center small text-muted">{{ number_format($row['d_plus'], 4) }}</td>
                                <td class="text-center small text-muted">{{ number_format($row['d_min'], 4) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $index === 0 ? 'bg-success fs-6' : 'bg-light text-dark border' }} px-3 py-2">
                                        {{ number_format($row['nilai'], 4) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($index === 0)
                                        <span class="badge bg-success px-2 py-1">Sangat Direkomendasikan</span>
                                    @elseif($index < 3)
                                        <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">Direkomendasikan</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1">Alternatif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Penjelasan Singkat Metode --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-light" style="border-radius: 16px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-success-custom mb-2">
                        <i class="bi bi-info-circle-fill me-1"></i>Penjelasan Perhitungan Rekomendasi:
                    </h6>
                    <p class="text-muted mb-2 small" style="line-height: 1.6;">
                        Perangkingan di atas dihasilkan dari kombinasi metode <strong>AHP</strong> (penentuan bobot kriteria resmi pakar) dan <strong>TOPSIS</strong> (perhitungan jarak relatif terhadap solusi ideal positif dan solusi ideal negatif).
                    </p>
                    <p class="text-muted mb-0 small" style="line-height: 1.6;">
                        Alternatif dengan <strong>Nilai Preferensi (C)</strong> tertinggi mendekati 1.0 merepresentasikan pestisida dengan performa terbaik pada kriteria efektivitas, keamanan, dan ketersediaan, serta biaya yang paling optimal.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
            <div class="fs-1 text-muted mb-3"><i class="bi bi-inbox"></i></div>
            <h5 class="fw-bold">Belum Ada Data Rekomendasi</h5>
            <p class="text-muted mb-3">Silakan pilih varietas padi dan sasaran OPT terlebih dahulu di halaman Dashboard.</p>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-success px-4 py-2 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    @endif

    {{-- Tombol Navigasi Bawah --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        @if(isset($opt) && count($ranking) > 0)
            <a href="{{ route('rekomendasi.objektif.pdf', ['varietas_id' => $varietas->id ?? '', 'opt_id' => $opt->id ?? '', 'budget_max' => $budgetMax ?? '', 'budget_min' => $budgetMin ?? '']) }}"
               class="btn btn-danger px-4 py-2 fw-bold d-inline-flex align-items-center gap-2"
               title="Unduh laporan hasil rekomendasi objektif dalam format PDF">
                <i class="bi bi-file-earmark-pdf-fill fs-5"></i>
                Unduh Laporan PDF
            </a>
            <a href="{{ route('ahp.user', ['varietas_id' => $varietas->id ?? '', 'opt_id' => $opt->id ?? '']) }}" class="btn btn-outline-warning px-4 py-2">
                <i class="bi bi-sliders me-1"></i> Coba Rekomendasi Subjektif (AHP Anda Sendiri)
            </a>
        @endif
    </div>

</div>

@endsection