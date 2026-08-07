@extends('layouts.app')

@section('title', 'Informasi Sistem')

@section('content')

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Panduan SPK</span>
            <h2 class="fw-bold text-success-custom">Informasi & Metodologi Sistem</h2>
            <p class="text-muted">
                Sistem Pendukung Keputusan Pemilihan Pestisida Terbaik Menggunakan Kombinasi Metode AHP (Analytical Hierarchy Process) dan TOPSIS.
            </p>
        </div>
    </div>

    {{-- Tentang Sistem --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Tentang Aplikasi SPK</h6>
        </div>
        <div class="card-body p-4">
            <p class="lead">
                Sistem Pendukung Keputusan (SPK) ini dirancang secara khusus untuk membantu para petani padi di BPP Kecamatan Mandirancan dalam memilih produk pestisida yang paling efektif, aman, dan efisien.
            </p>
            <p class="text-muted mb-0">
                Dengan mengintegrasikan parameter-parameter penting seperti harga, efektivitas, tingkat keamanan, dampak lingkungan, ketersediaan, serta kemudahan aplikasi, sistem ini mengeliminasi unsur subjektivitas dan memberikan rekomendasi yang sepenuhnya berlandaskan metode analisis ilmiah terstruktur.
            </p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Metode AHP --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-diagram-3-fill me-2"></i>Metode AHP (Analytical Hierarchy Process)</h6>
                </div>
                <div class="card-body p-4">
                    <p>
                        <strong>AHP</strong> digunakan untuk merumuskan tingkat kepentingan relatif (bobot prioritas) dari setiap kriteria keputusan. Hal ini dicapai melalui proses perbandingan berpasangan (pairwise comparisons) menggunakan Skala Saaty (1-9).
                    </p>
                    <p class="text-muted mb-0">
                        Sistem melakukan validasi matematis terhadap konsistensi pilihan pengguna dengan menghitung <em>Consistency Ratio (CR)</em>. Bobot hanya dianggap valid jika CR &lt; 0.1.
                    </p>
                </div>
            </div>
        </div>

        {{-- Metode TOPSIS --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-calculator-fill me-2"></i>Metode TOPSIS</h6>
                </div>
                <div class="card-body p-4">
                    <p>
                        <strong>TOPSIS</strong> (Technique for Order Preference by Similarity to Ideal Solution) menentukan alternatif terbaik dengan cara mencari alternatif yang memiliki jarak terdekat dengan solusi ideal positif (A⁺) sekaligus jarak terjauh dari solusi ideal negatif (A⁻).
                    </p>
                    <p class="text-muted mb-0">
                        Hasil akhirnya dinyatakan dalam <strong>Nilai Preferensi (C)</strong> berkisar antara 0 hingga 1. Alternatif dengan nilai C tertinggi adalah yang paling direkomendasikan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Alur Penggunaan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-arrow-right-circle-fill me-2"></i>Alur Kerja Pemilihan Rekomendasi</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded h-100">
                        <div class="fs-1 text-success mb-2">1</div>
                        <h6 class="fw-bold">Pilih Sasaran</h6>
                        <p class="text-muted small mb-0">Tentukan jenis hama atau penyakit yang menyerang padi Anda di halaman utama.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded h-100">
                        <div class="fs-1 text-success mb-2">2</div>
                        <h6 class="fw-bold">Pilih Jalur Rekomendasi</h6>
                        <p class="text-muted small mb-0">Gunakan <strong>Objektif</strong> (bobot pakar BPP) atau <strong>Subjektif</strong> (isi AHP sendiri).</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded h-100">
                        <div class="fs-1 text-success mb-2">3</div>
                        <h6 class="fw-bold">Proses TOPSIS</h6>
                        <p class="text-muted small mb-0">Sistem menyaring pestisida yang sesuai dan melakukan kalkulasi nilai kedekatan ideal.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-3 border rounded h-100">
                        <div class="fs-1 text-success mb-2">4</div>
                        <h6 class="fw-bold">Dapatkan Hasil</h6>
                        <p class="text-muted small mb-0">Lihat perankingan pestisida terbaik beserta kecocokan dosis penggunaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection