@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="container py-2">

    {{-- Alert Messages --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Bagian 1: Hero Section --}}
    <div class="row align-items-center mb-5 hero py-5 px-4 px-md-5">
        <div class="col-md-8 position-relative" style="z-index: 2;">
            {{-- Badge Indikator SPK --}}
            <span class="badge bg-emerald-light text-success-custom px-3 py-2 rounded-pill fw-bold mb-3 border border-emerald-subtle">
                <i class="bi bi-cpu-fill me-1"></i>Sistem Pendukung Keputusan Berbasis AHP-TOPSIS
            </span>
            {{-- Judul Display Hero --}}
            <h1 class="fw-extrabold display-5 mb-3 text-success-custom" style="font-weight: 800; letter-spacing: -1px; line-height: 1.25;">
                Rekomendasi Pestisida Presisi<br>
                <span style="background: linear-gradient(135deg, var(--primary-green), #047857); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Sesuai Varietas Padi & Sasaran OPT</span>
            </h1>
            {{-- Keterangan Singkat SPK --}}
            <p class="lead text-muted mb-4" style="max-width: 620px; font-weight: 400; line-height: 1.6; font-size: 1.05rem;">
                Membantu petani memilih pestisida paling efektif dan efisien berdasarkan <strong>varietas padi</strong> yang ditanam, <strong>hama/penyakit (OPT)</strong> yang menyerang, kandungan <strong>bahan aktif</strong>, serta pembobotan kriteria multi-dimensi.
            </p>
            {{-- Tombol Mulai Rekomendasi (Scroll ke Form Seleksi) --}}
            <a href="#langkah-rekomendasi" class="btn btn-success btn-lg px-4 py-3 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <span>Mulai Pilih Varietas & OPT</span>
                <i class="bi bi-arrow-down-circle-fill fs-5"></i>
            </a>
        </div>
        {{-- Ikon Ilustrasi Padi Melayang --}}
        <div class="col-md-4 text-center d-none d-md-block position-relative" style="z-index: 2;">
            <div class="image-wrapper position-relative">
                <img src="{{ asset('images/rice-icon.png') }}"
                     alt="Pestisida Padi"
                     class="img-fluid floating-animation"
                     width="260"
                     style="filter: drop-shadow(0 20px 30px rgba(16,185,129,0.2));"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/898/898236.png'">
            </div>
        </div>
    </div>

    {{-- Bagian 2: Form Pemilihan Bertingkat: Varietas Padi & Sasaran OPT --}}
    <div class="row mb-5 scroll-mt" id="langkah-rekomendasi">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                {{-- Header Langkah --}}
                <div class="card-header border-0 bg-success text-white py-3 px-4" style="background: linear-gradient(135deg, #059669, #10b981) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                            <i class="bi bi-diagram-3-fill"></i>
                            Langkah 1 & 2: Pilih Varietas Padi & Sasaran OPT
                        </h5>
                        @if($selectedVarietasId || $selectedOptId)
                            <a href="{{ route('reset-filter') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 fw-semibold">
                                <i class="bi bi-arrow-clockwise me-1"></i>Reset Pilihan
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Body Langkah --}}
                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="{{ route('dashboard') }}" method="GET" id="form-filter">
                        <div class="row g-4">
                            {{-- Dropdown Varietas Padi --}}
                            <div class="col-md-4">
                                <label for="varietas_id" class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                    <span class="badge bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">1</span>
                                    Pilih Varietas Padi:
                                </label>
                                <select name="varietas_id" id="varietas_id" class="form-select form-select-lg border-success-subtle shadow-xs" required onchange="this.form.submit()">
                                    <option value="">-- Pilih Varietas Padi --</option>
                                    @foreach($varietasPadis as $v)
                                        <option value="{{ $v->id }}" {{ $selectedVarietasId == $v->id ? 'selected' : '' }}>
                                            {{ $v->kode_varietas }} - {{ $v->nama_varietas }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted mt-1 d-block">
                                    <i class="bi bi-info-circle me-1"></i>Menyaring OPT yang relevan.
                                </small>
                            </div>

                            {{-- Dropdown Hama / Penyakit (OPT) --}}
                            <div class="col-md-5">
                                <label for="opt_id" class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                    <span class="badge bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">2</span>
                                    Pilih Hama / Penyakit (OPT):
                                </label>
                                <select name="opt_id" id="opt_id" class="form-select form-select-lg border-success-subtle shadow-xs" {{ !$selectedVarietasId ? 'disabled' : '' }} required onchange="this.form.submit()">
                                    <option value="">-- {{ $selectedVarietasId ? 'Pilih Hama / Penyakit' : 'Pilih Varietas Terlebih Dahulu' }} --</option>
                                    @foreach($availableOpts as $optItem)
                                        <option value="{{ $optItem->id }}" {{ $selectedOptId == $optItem->id ? 'selected' : '' }}>
                                            [{{ $optItem->jenis_opt }}] {{ $optItem->nama_opt }}
                                            @if(isset($optItem->pivot->status))
                                                ({{ ucfirst($optItem->pivot->status) }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted mt-1 d-block">
                                    <i class="bi bi-shield-exclamation me-1"></i>Hanya OPT sesuai varietas.
                                </small>
                            </div>

                            {{-- Input Budget Opsional --}}
                            <div class="col-md-3">
                                <label for="budget_max" class="form-label fw-bold text-dark d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">3</span>
                                    Batas Budget <small class="text-muted fw-normal">(Opsional)</small>:
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-success-subtle">Rp</span>
                                    <input type="number" 
                                           name="budget_max" 
                                           id="budget_max" 
                                           class="form-control form-control-lg border-success-subtle" 
                                           placeholder="Maks (Contoh: 70000)" 
                                           value="{{ $selectedBudgetMax ?? '' }}"
                                           min="0" 
                                           step="1000"
                                           {{ !$selectedVarietasId || !$selectedOptId ? 'disabled' : '' }}
                                           onchange="this.form.submit()">
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="bi bi-tag me-1"></i>Filter harga sebelum Ranking.
                                </small>
                            </div>
                        </div>
                    </form>

                    {{-- Informasi Detail Seleksi Terpilih --}}
                    @if($selectedVarietas && $selectedOpt)
                        <div class="mt-4 p-4 rounded-4 border border-success-subtle bg-light animate-fade-in">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="badge bg-success px-3 py-1 fs-6">
                                            <i class="bi bi-check-circle-fill me-1"></i>Seleksi Aktif
                                        </span>
                                        @if($varietasOptInfo)
                                            @php
                                                $statusClass = match(strtolower($varietasOptInfo->status)) {
                                                    'tahan' => 'bg-success-subtle text-success border-success',
                                                    'agak tahan' => 'bg-info-subtle text-info border-info',
                                                    'rentan' => 'bg-danger-subtle text-danger border-danger',
                                                    default => 'bg-warning-subtle text-warning border-warning'
                                                };
                                            @endphp
                                            <span class="badge border {{ $statusClass }} px-3 py-1">
                                                Status: {{ ucwords($varietasOptInfo->status) }}
                                            </span>
                                        @endif
                                        @if(!empty($selectedBudgetMax))
                                            <span class="badge bg-emerald-light text-success border border-success px-3 py-1">
                                                <i class="bi bi-wallet2 me-1"></i>Budget Maks: Rp{{ number_format($selectedBudgetMax, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1">
                                        {{ $selectedVarietas->nama_varietas }} &rarr; <span class="text-success">{{ $selectedOpt->nama_opt }}</span>
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        {{ $selectedOpt->deskripsi ?? 'OPT sasaran pada tanaman padi.' }}
                                        @if($varietasOptInfo && $varietasOptInfo->keterangan)
                                            <br><em>Catatan Varietas: {{ $varietasOptInfo->keterangan }}</em>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <span class="badge bg-dark text-white px-3 py-2 fs-6">
                                        <i class="bi bi-box-seam me-1"></i>{{ $alternatifs->count() }} Pestisida Lolos Filter
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 3: Hasil Filter Pestisida yang Sesuai & Pilihan Metode Rekomendasi --}}
    @if($selectedVarietasId && $selectedOptId)
    <div class="row mb-5 animate-fade-in">

        {{-- Sisi Kiri: Daftar Pestisida yang Sesuai Sasaran OPT --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-dark text-white py-3 px-4" style="background: #1e293b !important; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i>
                        Pestisida Sesuai ({{ $alternatifs->count() }})
                        @if(!empty($selectedBudgetMax))
                            <small class="text-white-50 fs-6">&le; Rp{{ number_format($selectedBudgetMax, 0, ',', '.') }}</small>
                        @endif
                    </h5>
                </div>
                <div class="card-body p-4 bg-white">
                    @if($alternatifs->isEmpty())
                        <div class="alert alert-warning mb-0 rounded-4 border-0 p-4">
                            <h6 class="fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Tidak Ada Pestisida yang Sesuai</h6>
                            <p class="small mb-0">
                                @if(!empty($selectedBudgetMax))
                                    Tidak ditemukan pestisida untuk sasaran OPT <strong>{{ $selectedOpt->nama_opt }}</strong> dengan harga di bawah <strong>Rp{{ number_format($selectedBudgetMax, 0, ',', '.') }}</strong>. Silakan naikkan batas budget atau kosongkan untuk melihat semua pilihan.
                                @else
                                    Belum tersedia data alternatif pestisida yang terdaftar untuk sasaran OPT <strong>{{ $selectedOpt->nama_opt }}</strong>.
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="list-group list-group-flush" style="max-height: 420px; overflow-y: auto; padding-right: 6px;">
                            @foreach($alternatifs as $alt)
                                <div class="list-group-item px-0 py-3 border-bottom border-light" style="transition: all 0.2s ease;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold text-success-custom fs-6">
                                            <span class="badge bg-secondary-subtle text-secondary me-1">{{ $alt->kode_alternatif }}</span>
                                            {{ $alt->nama_pestisida }}
                                        </h6>
                                        <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill" style="font-size: 0.7rem;">{{ $alt->jenis_pestisida }}</span>
                                    </div>
                                    <p class="mb-1 text-muted small">
                                        <strong>Bahan Aktif:</strong>
                                        <span class="text-dark">{{ $alt->bahan_aktif }}</span>
                                    </p>
                                    <p class="mb-0 text-muted small">
                                        <strong>Produsen:</strong> {{ $alt->produsen }}
                                        <span class="mx-1">&bull;</span>
                                        <strong>Dosis:</strong> {{ $alt->dosis }} {{ $alt->satuan }}
                                        @if($alt->harga)
                                            <span class="mx-1">&bull;</span>
                                            <strong>Harga:</strong> <span class="text-success fw-bold">Rp{{ number_format($alt->harga, 0, ',', '.') }}</span>
                                            @if($alt->ukuran_kemasan)
                                                <small class="text-muted">({{ $alt->ukuran_kemasan }} {{ $alt->satuan_kemasan }})</small>
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Pilihan Jalur Rekomendasi (Objektif vs Subjektif) --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-success text-white py-3 px-4" style="background: linear-gradient(135deg, #059669, #10b981) !important;">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-trophy-fill"></i>
                        Langkah 3: Pilih Metode Rekomendasi
                    </h5>
                </div>
                <div class="card-body p-4 bg-white d-flex flex-column justify-content-between">
                    <p class="text-muted mb-4">
                        Pilih metode pembobotan kriteria (Harga, Efektivitas, Keamanan, Dampak Lingkungan, Ketersediaan, Kemudahan) sebelum dilakukan perangkingan <strong>TOPSIS</strong>:
                    </p>

                    @if($alternatifs->isEmpty())
                        <div class="alert alert-secondary rounded-4 p-4 text-center">
                            <i class="bi bi-slash-circle fs-3 text-muted d-block mb-2"></i>
                            <p class="mb-0 small">Kalkulasi AHP-TOPSIS tidak dapat dijalankan karena belum ada pestisida yang sesuai dengan kriteria filter saat ini.</p>
                        </div>
                    @else
                        <div class="row g-4">
                            {{-- Kartu Jalur 1: Rekomendasi Objektif (Pakar) --}}
                            <div class="col-md-12">
                                <div class="card p-3 border border-success-subtle bg-success-subtle bg-opacity-10 h-100 hover-card-scale" style="border-radius: 16px;">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="icon-circle bg-success text-white p-2 rounded-3 fs-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; flex-shrink: 0;">
                                            <i class="bi bi-award-fill"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 fs-5">Rekomendasi Objektif (Pakar BPP)</h6>
                                            <p class="text-muted small mb-3">Menggunakan bobot prioritas kriteria resmi yang telah ditetapkan oleh Pakar Penyuluh BPP Mandirancan menggunakan metode AHP yang konsisten.</p>
                                            <a href="{{ route('rekomendasi.objektif', ['varietas_id' => $selectedVarietasId, 'opt_id' => $selectedOptId, 'budget_max' => $selectedBudgetMax, 'budget_min' => $selectedBudgetMin]) }}" class="btn btn-success w-100 fw-bold py-2 shadow-xs">
                                                Lihat Hasil Rekomendasi Objektif <i class="bi bi-chevron-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Kartu Jalur 2: Rekomendasi Subjektif (Petani) --}}
                            <div class="col-md-12">
                                <div class="card p-3 border border-warning-subtle bg-warning-subtle bg-opacity-10 h-100 hover-card-scale" style="border-radius: 16px;">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="icon-circle bg-warning text-white p-2 rounded-3 fs-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; flex-shrink: 0;">
                                            <i class="bi bi-sliders"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 fs-5">Rekomendasi Subjektif (Petani Mandiri)</h6>
                                            <p class="text-muted small mb-3">Isi perbandingan kepentingan kriteria sendiri sesuai kondisi lahan dan kemampuan modal Anda (misal: memprioritaskan harga murah atau keamanan).</p>
                                            <a href="{{ route('ahp.user', ['varietas_id' => $selectedVarietasId, 'opt_id' => $selectedOptId]) }}" class="btn btn-warning w-100 fw-bold py-2 shadow-xs">
                                                Isi Kuesioner AHP Petani <i class="bi bi-chevron-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Bagian 4: Metodologi Pengambilan Keputusan --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-light py-3 px-4 border-bottom border-light" style="background-color: #fafafa !important;">
                    <h5 class="mb-0 fw-bold text-success-custom d-flex align-items-center gap-2">
                        <i class="bi bi-bookmark-star-fill text-success"></i>
                        Alur & Metodologi Sistem Rekomendasi
                    </h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4 text-center mb-4">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="fs-2 text-success mb-2">🌾</div>
                                <h6 class="fw-bold mb-1">1. Varietas Padi</h6>
                                <small class="text-muted">16 varietas padi terverifikasi</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="fs-2 text-success mb-2">🐛</div>
                                <h6 class="fw-bold mb-1">2. Sasaran OPT</h6>
                                <small class="text-muted">Hama & Penyakit spesifik</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="fs-2 text-success mb-2">🧪</div>
                                <h6 class="fw-bold mb-1">3. Bahan Aktif & Dosis</h6>
                                <small class="text-muted">Penyaringan pestisida terdaftar</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-4 h-100">
                                <div class="fs-2 text-success mb-2">🏆</div>
                                <h6 class="fw-bold mb-1">4. AHP - TOPSIS</h6>
                                <small class="text-muted">Perangkingan ilmiah & presisi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@push('styles')
<style>
    .bg-emerald-light {
        background-color: #ecfdf5;
    }
    .floating-animation {
        animation: float 4s ease-in-out infinite;
    }
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(1deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .scroll-mt {
        scroll-margin-top: 2rem;
    }
    .hover-card-scale {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .hover-card-scale:hover {
        transform: translateY(-2px) scale(1.01);
        border-color: var(--primary-green) !important;
    }
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@endsection