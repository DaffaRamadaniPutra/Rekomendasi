{{-- Sidebar Panel Navigasi Admin --}}
<div class="sidebar text-white py-4 d-flex flex-column h-100">

    {{-- Branding --}}
    <div class="px-4 pb-3 mb-2 border-bottom d-flex justify-content-between align-items-center" style="border-color: rgba(255,255,255,0.08) !important;">
        <div>
            <h5 class="mb-0 fw-extrabold text-white d-flex align-items-center gap-2" style="font-weight: 800; font-size: 1.1rem; letter-spacing: -0.5px;">
                <i class="bi bi-leaf-fill" style="color: #10b981 !important;"></i>
                <span>SPK PESTISIDA</span>
            </h5>
            <small class="text-white-50 fw-semibold text-uppercase" style="font-size: 0.6rem; letter-spacing: 1px;">Panel Administrator</small>
        </div>
        <button type="button" class="btn-close btn-close-white d-md-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
    </div>

    {{-- Menu Navigasi --}}
    <div class="navigation-links px-2 flex-grow-1" style="overflow-y: auto;">

        {{-- Dashboard --}}
        <a href="{{ route('dashboardadmin') }}" class="rounded-3 {{ request()->routeIs('dashboardadmin') ? 'active-link' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        {{-- === DATA PERTANIAN === --}}
        <div class="px-4 py-2 mt-3 text-uppercase text-white-50 fw-bold" style="font-size: 0.6rem; letter-spacing: 1.5px;">
            Data Pertanian
        </div>

        <a href="{{ route('varietas.index') }}" class="rounded-3 {{ request()->routeIs('varietas.*') ? 'active-link' : '' }}">
            <i class="bi bi-flower1"></i>
            <span>Varietas Padi</span>
        </a>

        <a href="{{ route('opt.index') }}" class="rounded-3 {{ request()->routeIs('opt.*') ? 'active-link' : '' }}">
            <i class="bi bi-bug-fill"></i>
            <span>Hama & Penyakit</span>
        </a>

        <a href="{{ route('varietas-opt.index') }}" class="rounded-3 {{ request()->routeIs('varietas-opt.*') ? 'active-link' : '' }}">
            <i class="bi bi-diagram-3-fill"></i>
            <span>Relasi Varietas-OPT</span>
        </a>

        <a href="{{ route('bahan-aktif.index') }}" class="rounded-3 {{ request()->routeIs('bahan-aktif.*') ? 'active-link' : '' }}">
            <i class="bi bi-capsule"></i>
            <span>Bahan Aktif</span>
        </a>

        {{-- === DATA SPK === --}}
        <div class="px-4 py-2 mt-3 text-uppercase text-white-50 fw-bold" style="font-size: 0.6rem; letter-spacing: 1.5px;">
            Data SPK
        </div>

        <a href="{{ route('kriteria.index') }}" class="rounded-3 {{ request()->routeIs('kriteria.*') ? 'active-link' : '' }}">
            <i class="bi bi-list-stars"></i>
            <span>Data Kriteria</span>
        </a>

        <a href="{{ route('alternatif.index') }}" class="rounded-3 {{ request()->routeIs('alternatif.*') ? 'active-link' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            <span>Data Pestisida</span>
        </a>

        <a href="{{ route('pestisida-opt.index') }}" class="rounded-3 {{ request()->routeIs('pestisida-opt.*') ? 'active-link' : '' }}">
            <i class="bi bi-link-45deg"></i>
            <span>Relasi Pestisida-OPT</span>
        </a>

        <a href="{{ route('nilai-alternatif.index') }}" class="rounded-3 {{ request()->routeIs('nilai-alternatif.*') ? 'active-link' : '' }}">
            <i class="bi bi-ui-checks"></i>
            <span>Nilai Alternatif</span>
        </a>

        {{-- === PERHITUNGAN === --}}
        <div class="px-4 py-2 mt-3 text-uppercase text-white-50 fw-bold" style="font-size: 0.6rem; letter-spacing: 1.5px;">
            Perhitungan
        </div>

        <a href="{{ route('ahp.admin') }}" class="rounded-3 {{ request()->routeIs('ahp.admin*') ? 'active-link' : '' }}">
            <i class="bi bi-sliders2-vertical"></i>
            <span>Perbandingan AHP</span>
        </a>

        <a href="{{ route('perhitungan.ahp') }}" class="rounded-3 {{ request()->routeIs('perhitungan.ahp') ? 'active-link' : '' }}">
            <i class="bi bi-calculator-fill"></i>
            <span>Bobot AHP Pakar</span>
        </a>

        <a href="{{ route('perhitungan.topsis') }}" class="rounded-3 {{ request()->routeIs('perhitungan.topsis') ? 'active-link' : '' }}">
            <i class="bi bi-bar-chart-steps"></i>
            <span>Perhitungan TOPSIS</span>
        </a>

        <a href="{{ route('rekomendasi.objektif.admin') }}" class="rounded-3 {{ request()->routeIs('rekomendasi.objektif.admin') ? 'active-link' : '' }}">
            <i class="bi bi-trophy-fill"></i>
            <span>Hasil Rekomendasi</span>
        </a>

        {{-- === LAPORAN & USER === --}}
        <div class="px-4 py-2 mt-3 text-uppercase text-white-50 fw-bold" style="font-size: 0.6rem; letter-spacing: 1.5px;">
            Lainnya
        </div>

        <a href="{{ route('laporan.rekomendasi') }}" class="rounded-3 {{ request()->routeIs('laporan.*') ? 'active-link' : '' }}">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>Laporan & PDF</span>
        </a>

        <a href="{{ route('user.index') }}" class="rounded-3 {{ request()->routeIs('user.*') ? 'active-link' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Data User</span>
        </a>

    </div>

</div>