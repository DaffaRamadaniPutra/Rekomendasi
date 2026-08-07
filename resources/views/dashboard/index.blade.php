@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<div class="container py-2">

    {{-- Bagian 1: Hero Section (Banner Sambutan & Deskripsi SPK) --}}
    <div class="row align-items-center mb-5 hero py-5 px-4 px-md-5">
        <div class="col-md-8 position-relative" style="z-index: 2;">
            {{-- Badge Indikator SPK --}}
            <span class="badge bg-emerald-light text-success-custom px-3 py-2 rounded-pill fw-bold mb-3 border border-emerald-subtle">
                <i class="bi bi-cpu-fill me-1"></i>Sistem Pendukung Keputusan (SPK)
            </span>
            {{-- Judul Display Hero --}}
            <h1 class="fw-extrabold display-4 mb-3 text-success-custom" style="font-weight: 800; letter-spacing: -1.5px; line-height: 1.2;">
                Pilih Pestisida Tepat,<br><span style="background: linear-gradient(135deg, var(--primary-green), #047857); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Hasil Panen Melimpah</span>
            </h1>
            {{-- Keterangan Singkat SPK --}}
            <p class="lead text-muted mb-4" style="max-width: 600px; font-weight: 400; line-height: 1.6;">
                Membantu petani di Kecamatan Mandirancan menentukan pestisida terbaik secara ilmiah dan objektif dengan metode **AHP** (Analytical Hierarchy Process) dan **TOPSIS**.
            </p>
            {{-- Tombol Mulai Rekomendasi (Scroll ke Form Seleksi) --}}
            <a href="#mulai" class="btn btn-success btn-lg px-4 py-3 fw-bold shadow-sm d-inline-flex align-items-center gap-2">
                <span>Mulai Rekomendasi</span>
                <i class="bi bi-chevron-down fs-5"></i>
            </a>
        </div>
        {{-- Ikon Ilustrasi Padi Melayang --}}
        <div class="col-md-4 text-center d-none d-md-block position-relative" style="z-index: 2;">
            <div class="image-wrapper position-relative">
                <img src="{{ asset('images/rice-icon.png') }}"
                     alt="Pestisida Padi"
                     class="img-fluid floating-animation"
                     width="300"
                     style="filter: drop-shadow(0 20px 30px rgba(16,185,129,0.15));">
            </div>
        </div>
    </div>

    {{-- Bagian 2: Form Pemilihan Sasaran Hama/Penyakit (Langkah Kesatu) --}}
    <div class="row mb-5 scroll-mt" id="mulai">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                {{-- Header Langkah 1 --}}
                <div class="card-header border-0 bg-success text-white py-3 px-4" style="background: linear-gradient(135deg, #059669, #10b981) !important;">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-search-heart"></i>
                        Langkah 1: Pilih Sasaran Hama atau Penyakit Tanaman Padi
                    </h5>
                </div>
                {{-- Body Langkah 1 --}}
                <div class="card-body p-4 p-md-5 bg-white">
                    <p class="text-muted mb-4">
                        Pilih jenis hama atau penyakit yang sedang menyerang tanaman padi Anda. Sistem akan menyaring pestisida yang sesuai sebelum melakukan kalkulasi nilai preferensi.
                    </p>

                    {{-- Form Filter Hama --}}
                    <form action="{{ route('dashboard') }}" method="GET" class="row g-3 align-items-center">
                        <div class="col-md-8">
                            <label for="sasaran" class="form-label fw-bold text-secondary">Sasaran Hama / Penyakit</label>
                            <select name="sasaran" id="sasaran" class="form-select form-select-lg border-success-subtle shadow-xs" required>
                                <option value="">-- Pilih Hama atau Penyakit --</option>
                                @foreach($sasarans as $item)
                                    <option value="{{ $item }}" {{ $selectedSasaran == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end" style="height: 100%;">
                            <button type="submit" class="btn btn-success btn-lg w-100 py-3 mt-md-4 shadow-sm fw-bold">
                                <i class="bi bi-funnel-fill me-2"></i>Filter Pestisida
                            </button>
                        </div>
                    </form>

                    {{-- Alert Info Filter Terpilih --}}
                    @if($selectedSasaran)
                        <div class="mt-4 d-flex align-items-center justify-content-between bg-light p-3 rounded-4 border border-success-subtle animate-fade-in">
                            <div>
                                <i class="bi bi-check2-circle text-success me-2 fs-5"></i>
                                Sasaran terpilih: <strong class="text-success">{{ $selectedSasaran }}</strong>
                            </div>
                            <a href="{{ route('reset-filter') }}" class="btn btn-outline-danger btn-sm px-3 rounded-pill fw-semibold">
                                <i class="bi bi-x-circle me-1"></i>Hapus Filter
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 3: Hasil Filter Pestisida & Penentuan Bobot (Hanya Tampil Jika Filter Terpilih) --}}
    @if($selectedSasaran)
    <div class="row mb-5 animate-fade-in">
        
        {{-- Sisi Kiri: Daftar Pestisida yang Cocok --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-dark text-white py-3 px-4" style="background: #1e293b !important; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-success"></i>
                        Pestisida yang Sesuai ({{ $alternatifs->count() }})
                    </h5>
                </div>
                <div class="card-body p-4 bg-white">
                    @if($alternatifs->isEmpty())
                        <div class="alert alert-warning mb-0 rounded-4">
                            Tidak ditemukan pestisida dengan sasaran hama/penyakit <strong>{{ $selectedSasaran }}</strong>.
                        </div>
                    @else
                        <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto; padding-right: 8px;">
                            @foreach($alternatifs as $alt)
                                <div class="list-group-item px-0 py-3 border-bottom border-light" style="transition: all 0.2s ease;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold text-success-custom fs-6">{{ $alt->nama_pestisida }}</h6>
                                        <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill" style="font-size: 0.7rem;">{{ $alt->jenis_pestisida }}</span>
                                    </div>
                                    <p class="mb-1 text-muted small"><strong>Bahan Aktif:</strong> {{ $alt->bahan_aktif }}</p>
                                    <p class="mb-0 text-muted small"><strong>Produsen:</strong> {{ $alt->produsen }} <span class="mx-1">|</span> <strong>Dosis:</strong> {{ $alt->dosis }} {{ $alt->satuan }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Pilihan Jenis Rekomendasi (Langkah Kedua) --}}
        <div class="col-lg-6 mb-4">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-success text-white py-3 px-4" style="background: linear-gradient(135deg, #059669, #10b981) !important;">
                    <h5 class="card-title mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-patch-check-fill"></i>
                        Langkah 2: Pilih Metode Rekomendasi
                    </h5>
                </div>
                <div class="card-body p-4 bg-white d-flex flex-column justify-content-between">
                    <p class="text-muted mb-4">
                        Tentukan bagaimana bobot kriteria kepentingan (Harga, Efektivitas, Keamanan, dll) didefinisikan:
                    </p>

                    <div class="row g-4">
                        {{-- Kartu Pilihan 1: Rekomendasi Objektif (Pakar) --}}
                        <div class="col-md-12">
                            <div class="card p-3 border border-success-subtle bg-success-subtle bg-opacity-10 h-100 hover-card-scale" style="border-radius: 16px;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle bg-success text-white p-2 rounded-3 fs-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="bi bi-award-fill"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1 fs-5">Rekomendasi Objektif (Pakar)</h6>
                                        <p class="text-muted small mb-3">Menggunakan bobot kriteria hasil analisis perbandingan kriteria AHP yang telah ditetapkan oleh Pakar BPP Mandirancan.</p>
                                        <a href="{{ route('rekomendasi.objektif') }}" class="btn btn-success w-100 fw-bold py-2 shadow-xs">
                                            Analisis Objektif <i class="bi bi-chevron-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kartu Pilihan 2: Rekomendasi Subjektif (Petani) --}}
                        <div class="col-md-12">
                            <div class="card p-3 border border-warning-subtle bg-warning-subtle bg-opacity-10 h-100 hover-card-scale" style="border-radius: 16px;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="icon-circle bg-warning text-white p-2 rounded-3 fs-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="bi bi-sliders"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1 fs-5">Rekomendasi Subjektif (Petani)</h6>
                                        <p class="text-muted small mb-3">Anda sendiri yang menentukan perbandingan prioritas kriteria menggunakan form AHP interaktif sesuai kebutuhan lahan Anda.</p>
                                        <a href="{{ route('ahp.user') }}" class="btn btn-warning w-100 fw-bold py-2 shadow-xs">
                                            Sesuaikan Kriteria Anda <i class="bi bi-chevron-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Tentang Sistem --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-light py-3 px-4 border-bottom border-light" style="background-color: #fafafa !important;">
                    <h5 class="mb-0 fw-bold text-success-custom d-flex align-items-center gap-2">
                        <i class="bi bi-bookmark-star-fill text-success"></i>
                        Metodologi Pengambilan Keputusan
                    </h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-6 border-end border-light">
                            <div class="d-flex gap-3">
                                <span class="badge bg-success text-white fs-5 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 50%;">1</span>
                                <div>
                                    <h6 class="fw-bold fs-5 text-dark mb-2">Analytical Hierarchy Process (AHP)</h6>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        Menentukan bobot prioritas kriteria secara ilmiah. Melalui perbandingan berpasangan antar kriteria, sistem mendeteksi konsistensi logika pengambil keputusan (Consistency Ratio < 0.1).
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex gap-3">
                                <span class="badge bg-success text-white fs-5 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; border-radius: 50%;">2</span>
                                <div>
                                    <h6 class="fw-bold fs-5 text-dark mb-2">TOPSIS (Technique for Order Preference)</h6>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        Melakukan perangkingan alternatif pestisida. TOPSIS menghitung alternatif yang memiliki jarak terdekat dengan solusi ideal positif dan terjauh dengan solusi ideal negatif.
                                    </p>
                                </div>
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
        50% { transform: translateY(-12px) rotate(1deg); }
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