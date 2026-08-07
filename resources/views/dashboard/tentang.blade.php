@extends('layouts.app')

@section('title', 'Tentang Sistem')

@section('content')

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Profil Penelitian</span>
            <h2 class="fw-bold text-success-custom">Tentang Aplikasi & Peneliti</h2>
            <p class="text-muted">
                Informasi detail mengenai latar belakang, tujuan sistem, serta biodata peneliti pengembang aplikasi SPK.
            </p>
        </div>
    </div>

    {{-- Profil Penelitian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-book-half me-2"></i>Judul Penelitian / Skripsi</h6>
        </div>
        <div class="card-body p-4 bg-light">
            <blockquote class="blockquote mb-0 text-center py-2 text-success-custom fw-bold" style="font-size: 1.2rem;">
                "IMPLEMENTASI METODE ANALYTICAL HIERARCHY PROCESS (AHP) DAN TECHNIQUE FOR ORDER PREFERENCE BY SIMILARITY TO IDEAL SOLUTION (TOPSIS) DALAM REKOMENDASI PEMILIHAN PESTISIDA PADA TANAMAN PADI"
            </blockquote>
            <p class="text-muted text-center mt-3 mb-0 small">
                Observasi Lapangan: Balai Penyuluhan Pertanian (BPP) Kecamatan Mandirancan, Kabupaten Kuningan, Jawa Barat.
            </p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        {{-- Tujuan --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-bullseye me-2"></i>Tujuan Sistem</h6>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item px-0 py-2 border-0 d-flex gap-2">
                            <span>✅</span>
                            <span>Menyediakan rekomendasi pestisida padi yang teruji secara ilmiah.</span>
                        </li>
                        <li class="list-group-item px-0 py-2 border-0 d-flex gap-2">
                            <span>✅</span>
                            <span>Membantu petani menghemat waktu dan biaya dalam membasmi hama.</span>
                        </li>
                        <li class="list-group-item px-0 py-2 border-0 d-flex gap-2">
                            <span>✅</span>
                            <span>Mengurangi dampak buruk lingkungan akibat pemilihan bahan kimia yang salah.</span>
                        </li>
                        <li class="list-group-item px-0 py-2 border-0 d-flex gap-2">
                            <span>✅</span>
                            <span>Mendigitalisasi kearifan penyuluhan pertanian di BPP Mandirancan.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Peneliti --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-person-badge-fill me-2"></i>Profil Peneliti</h6>
                </div>
                <div class="card-body p-4">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td width="35%" class="fw-bold text-muted py-2">Nama Peneliti</td>
                            <td width="5%" class="py-2">:</td>
                            <td class="py-2 fw-bold text-success-custom">Daffa Ramadani Putra</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted py-2">NIM</td>
                            <td>:</td>
                            <td class="py-2 fw-bold">220511150</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted py-2">Program Studi</td>
                            <td>:</td>
                            <td class="py-2">Teknik Informatika</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted py-2">Fakultas</td>
                            <td>:</td>
                            <td class="py-2">Fakultas Teknik</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted py-2">Universitas</td>
                            <td>:</td>
                            <td class="py-2">Universitas Muhammadiyah Cirebon</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection