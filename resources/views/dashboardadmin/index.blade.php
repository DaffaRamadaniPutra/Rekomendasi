@extends('layouts.admin.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Dashboard Panel Admin</h3>
            <p class="text-muted">Selamat datang di Panel Administrasi SPK Rekomendasi Pemilihan Pestisida Padi.</p>
        </div>
    </div>

    {{-- Statistik Cards --}}
    <div class="row g-3">
        {{-- Varietas Padi --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #059669, #10b981); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Varietas Padi</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalVarietas }}</h2>
                </div>
            </div>
        </div>

        {{-- Hama & Penyakit (OPT) --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #b91c1c, #ef4444); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Hama & Penyakit</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalOpt }}</h2>
                </div>
            </div>
        </div>

        {{-- Bahan Aktif --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #0284c7, #38bdf8); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Bahan Aktif</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalBahanAktif }}</h2>
                </div>
            </div>
        </div>

        {{-- Alternatif Pestisida --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #166534, #22c55e); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Pestisida</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalAlternatif }}</h2>
                </div>
            </div>
        </div>

        {{-- Total Kriteria --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #ea580c, #f97316); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Kriteria SPK</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalKriteria }}</h2>
                </div>
            </div>
        </div>

        {{-- Nilai Keputusan --}}
        <div class="col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #4338ca, #6366f1); border-radius: 16px;">
                <div class="card-body p-3 text-center d-flex flex-column justify-content-center">
                    <small class="text-white-50 text-uppercase fw-bold d-block mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Nilai Matriks</small>
                    <h2 class="fw-extrabold m-0" style="font-weight: 800;">{{ $totalNilai }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Akses Cepat Navigasi --}}
    <div class="card border-0 shadow-sm mt-4" style="border-radius: 16px;">
        <div class="card-header bg-success text-white py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill me-2"></i>Akses Manajemen Cepat Data Master</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('varietas.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-flower1 fs-3"></i>
                        <span>Varietas Padi</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('opt.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-bug-fill fs-3"></i>
                        <span>Hama & Penyakit (OPT)</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('varietas-opt.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-diagram-3-fill fs-3"></i>
                        <span>Relasi Varietas - OPT</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('bahan-aktif.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-capsule fs-3"></i>
                        <span>Bahan Aktif</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('alternatif.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-box-seam-fill fs-3"></i>
                        <span>Pestisida (Alternatif)</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('pestisida-opt.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-link-45deg fs-3"></i>
                        <span>Relasi Pestisida - OPT</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('ahp.admin') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-sliders2-vertical fs-3"></i>
                        <span>Perbandingan AHP Pakar</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('rekomendasi.objektif.admin') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-xs d-flex flex-column align-items-center gap-1 rounded-4">
                        <i class="bi bi-calculator-fill fs-3"></i>
                        <span>Perhitungan TOPSIS</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Alur --}}
    <div class="card border-0 shadow-sm mt-4 mb-4" style="border-radius: 16px;">
        <div class="card-header bg-dark text-white py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Struktur Alur Keputusan SPK Presisi</h6>
        </div>
        <div class="card-body p-4">
            <p class="text-muted">
                Sistem rekomendasi pestisida ini mengintegrasikan rantai keputusan dari level agronomi lapangan hingga kalkulasi matriks kuantitatif:
            </p>
            <div class="p-3 bg-light rounded-4 border font-monospace small text-center text-dark">
                <strong>VARIETAS PADI</strong> &rarr; <strong>SASARAN OPT</strong> &rarr; <strong>PESTISIDA SESUAI</strong> &rarr; <strong>BAHAN AKTIF</strong> &rarr; <strong>NILAI KRITERIA (6 Kriteria)</strong> &rarr; <strong>BOBOT AHP</strong> &rarr; <strong>TOPSIS</strong> &rarr; <strong>HASIL RANKING</strong>
            </div>
        </div>
    </div>

</div>

@endsection