{{-- Sidebar Utama Panel Navigasi Kiri --}}
<div class="sidebar text-white py-4 d-flex flex-column h-100 justify-content-between">

    <div>
        {{-- Branding Area / Judul Atas Sidebar --}}
        <div class="px-4 pb-4 mb-3 border-bottom border-secondary-subtle d-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.08) !important;">
            <div>
                <h5 class="mb-0 fw-extrabold text-white d-flex align-items-center gap-2 style-brand-title" style="font-weight: 800; font-size: 1.15rem; letter-spacing: -0.5px;">
                    <i class="bi bi-leaf-fill text-success" style="color: #10b981 !important;"></i>
                    <span>SPK PESTISIDA</span>
                </h5>
                <small class="text-white-50 fw-semibold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Admin Dashboard</small>
            </div>
            {{-- Tombol Close (Hanya Muncul di Mobile/Layar Kecil untuk menutup sidebar) --}}
            <button type="button" class="btn-close btn-close-white d-md-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
        </div>

        {{-- Kumpulan Link Navigasi --}}
        <div class="navigation-links px-2">
            
            {{-- Menu Utama: Dashboard --}}
            <a href="{{ route('dashboardadmin') }}"
               class="rounded-3 {{ request()->routeIs('dashboardadmin') ? 'active-link' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            {{-- Kategori: Data Master --}}
            <div class="px-4 py-2 mt-4 text-uppercase text-white-50 fw-bold" style="font-size: 0.65rem; letter-spacing: 1.5px;">
                Data Master
            </div>

            {{-- Menu: Data Kriteria SPK --}}
            <a href="{{ route('kriteria.index') }}"
               class="rounded-3 {{ request()->routeIs('kriteria.*') ? 'active-link' : '' }}">
                <i class="bi bi-list-stars"></i>
                <span>Data Kriteria</span>
            </a>

            {{-- Menu: Data Alternatif Pestisida --}}
            <a href="{{ route('alternatif.index') }}"
               class="rounded-3 {{ request()->routeIs('alternatif.*') ? 'active-link' : '' }}">
                <i class="bi bi-box-seam-fill"></i>
                <span>Pestisida (Alternatif)</span>
            </a>

            {{-- Menu: Penilaian Setiap Alternatif (Matriks X) --}}
            <a href="{{ route('nilai-alternatif.index') }}"
               class="rounded-3 {{ request()->routeIs('nilai-alternatif.*') ? 'active-link' : '' }}">
                <i class="bi bi-ui-checks"></i>
                <span>Nilai Alternatif</span>
            </a>

            {{-- Kategori: Perhitungan Metode --}}
            <div class="px-4 py-2 mt-4 text-uppercase text-white-50 fw-bold" style="font-size: 0.65rem; letter-spacing: 1.5px;">
                Perhitungan
            </div>

            {{-- Menu: Input Perbandingan AHP (Saaty) --}}
            <a href="{{ route('ahp.admin') }}"
               class="rounded-3 {{ request()->routeIs('ahp.admin*') ? 'active-link' : '' }}">
                <i class="bi bi-sliders2-vertical"></i>
                <span>Perbandingan AHP</span>
            </a>

            {{-- Menu: Halaman Analisis Rekomendasi Objektif --}}
            <a href="{{ route('rekomendasi.objektif.admin') }}"
               class="rounded-3 {{ request()->routeIs('rekomendasi.objektif.admin') ? 'active-link' : '' }}">
                <i class="bi bi-check-circle-fill"></i>
                <span>Rekomendasi Objektif</span>
            </a>

            {{-- Menu: Langkah Detail Bobot AHP --}}
            <a href="{{ route('perhitungan.ahp') }}"
               class="rounded-3 {{ request()->routeIs('perhitungan.ahp') ? 'active-link' : '' }}">
                <i class="bi bi-calculator-fill"></i>
                <span>Bobot AHP</span>
            </a>

            {{-- Menu: Langkah Detail Perhitungan TOPSIS --}}
            <a href="{{ route('perhitungan.topsis') }}"
               class="rounded-3 {{ request()->routeIs('perhitungan.topsis') ? 'active-link' : '' }}">
                <i class="bi bi-bar-chart-steps"></i>
                <span>Perhitungan TOPSIS</span>
            </a>

            {{-- Kategori: Laporan & Hak Akses --}}
            <div class="px-4 py-2 mt-4 text-uppercase text-white-50 fw-bold" style="font-size: 0.65rem; letter-spacing: 1.5px;">
                Laporan & User
            </div>

            {{-- Menu: Laporan SPK & PDF --}}
            <a href="{{ route('laporan.rekomendasi') }}"
               class="rounded-3 {{ request()->routeIs('laporan.*') ? 'active-link' : '' }}">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                <span>Laporan SPK</span>
            </a>

            {{-- Menu: Manajemen User Admin/Pakar --}}
            <a href="{{ route('user.index') }}"
               class="rounded-3 {{ request()->routeIs('user.*') ? 'active-link' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Data User</span>
            </a>
        </div>
    </div>

    {{-- Link Bagian Bawah Sidebar --}}
    <div class="px-2 mt-4">
        <div class="px-3 mb-3">
            <hr class="border-secondary-subtle" style="border-color: rgba(255,255,255,0.08) !important;">
        </div>

        {{-- Menu Pintasan Kembali ke Website Publik --}}
        <a href="{{ route('dashboard') }}" class="rounded-3 text-info d-flex align-items-center gap-2 px-4 py-2" style="font-size: 0.9rem; font-weight: 600; text-decoration: none; transition: all 0.2s ease;">
            <i class="bi bi-globe2"></i>
            <span>Lihat Website</span>
        </a>

        {{-- Tombol Logout --}}
        <div class="px-3 mt-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold" style="border-radius: 8px;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

</div>