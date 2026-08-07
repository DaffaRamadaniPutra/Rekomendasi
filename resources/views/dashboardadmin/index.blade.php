@extends('layouts.admin.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Dashboard Panel Admin</h3>
            <p class="text-muted">Selamat datang kembali! Berikut adalah ringkasan status data pendukung keputusan pemilihan pestisida padi.</p>
        </div>
    </div>

    {{-- Statistik Cards --}}
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #1b5e20, #2e7d32);">
                <div class="card-body p-4 text-center">
                    <h6 class="text-white-50 uppercase fw-bold mb-2">Total Kriteria</h6>
                    <h1 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 3rem;">{{ $totalKriteria }}</h1>
                    <i class="bi bi-list-check position-absolute bottom-0 end-0 opacity-10 m-3" style="font-size: 4rem; line-height: 1;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #2e7d32, #4caf50);">
                <div class="card-body p-4 text-center">
                    <h6 class="text-white-50 uppercase fw-bold mb-2">Alternatif Pestisida</h6>
                    <h1 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 3rem;">{{ $totalAlternatif }}</h1>
                    <i class="bi bi-shield-fill-check position-absolute bottom-0 end-0 opacity-10 m-3" style="font-size: 4rem; line-height: 1;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #e65100, #ff9800);">
                <div class="card-body p-4 text-center">
                    <h6 class="text-white-50 uppercase fw-bold mb-2">Nilai Keputusan</h6>
                    <h1 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 3rem;">{{ $totalNilai }}</h1>
                    <i class="bi bi-grid-3x3-gap position-absolute bottom-0 end-0 opacity-10 m-3" style="font-size: 4rem; line-height: 1;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #1a237e, #3f51b5);">
                <div class="card-body p-4 text-center">
                    <h6 class="text-white-50 uppercase fw-bold mb-2">Pengguna Terdaftar</h6>
                    <h1 class="fw-extrabold mb-0" style="font-weight: 800; font-size: 3rem;">{{ $totalUser }}</h1>
                    <i class="bi bi-people-fill position-absolute bottom-0 end-0 opacity-10 m-3" style="font-size: 4rem; line-height: 1;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Cepat --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill me-2"></i>Akses Navigasi Cepat</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('kriteria.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-list-check fs-3"></i>
                        <span>Kelola Kriteria</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('alternatif.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-shield-fill-check fs-3"></i>
                        <span>Kelola Alternatif</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('ahp.admin') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-diagram-3 fs-3"></i>
                        <span>Pairwise AHP</span>
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('nilai-alternatif.index') }}" class="btn btn-outline-success w-100 py-3 fw-bold shadow-sm d-flex flex-column align-items-center gap-2">
                        <i class="bi bi-grid-3x3-gap fs-3"></i>
                        <span>Input Nilai Matriks</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Sistem --}}
    <div class="card border-0 shadow-sm mt-4 mb-4">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Ringkasan Operasional SPK</h6>
        </div>
        <div class="card-body p-4">
            <p>
                Sistem Pendukung Keputusan (SPK) Rekomendasi Pemilihan Pestisida pada Tanaman Padi ini berjalan secara hibrida menggunakan dua metode ilmiah:
            </p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>AHP (Analytical Hierarchy Process)</h6>
                        <p class="mb-0 small text-muted">Menentukan nilai bobot kriteria prioritas pakar pertanian dengan menguji Consistency Ratio (CR &lt; 0.1) untuk konsistensi matriks.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>TOPSIS (Ideal Solution)</h6>
                        <p class="mb-0 small text-muted">Menghitung ranking alternatif terbaik dengan menyeimbangkan kedekatan terhadap solusi ideal positif dan solusi ideal negatif.</p>
                    </div>
                </div>
            </div>
            <div class="alert alert-warning border-0 rounded-3 p-3 mt-4 mb-0 text-warning-emphasis">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Penting:</strong> Pastikan seluruh nilai alternatif terhadap kriteria telah diinput secara lengkap pada matriks keputusan sebelum melakukan analisis agar perhitungan perankingan TOPSIS berjalan dengan akurat.
            </div>
        </div>
    </div>

</div>

@endsection