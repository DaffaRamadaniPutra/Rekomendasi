{{-- Navigasi Utama Bagian Atas dengan Efek Transparansi Blur (Glassmorphism) --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: rgba(6, 78, 59, 0.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 16px 0; z-index: 1030;">

    <div class="container">

        {{-- Logo / Brand SPK Pestisida dengan Ikon Daun --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-extrabold fs-4" href="{{ route('dashboard') }}" style="letter-spacing: -0.5px; font-weight: 800;">
            <span style="background: linear-gradient(135deg, #34d399, #10b981); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-leaf-fill me-1"></i>SPK Pestisida
            </span>
        </a>

        {{-- Tombol Toggle Menu saat Layar Ponsel --}}
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Daftar Link Navigasi --}}
        <div class="collapse navbar-collapse" id="navbarUser">

            <ul class="navbar-nav ms-auto align-items-center gap-2">

                {{-- Halaman Beranda (Dashboard) --}}
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-3 text-white-50 fw-semibold {{ request()->routeIs('dashboard') ? 'active text-white' : '' }}" href="{{ route('dashboard') }}" style="transition: all 0.2s ease;">
                        Dashboard
                    </a>
                </li>

                {{-- Halaman Informasi Pestisida & Hama --}}
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-3 text-white-50 fw-semibold {{ request()->routeIs('informasi') ? 'active text-white' : '' }}" href="{{ route('informasi') }}" style="transition: all 0.2s ease;">
                        Informasi
                    </a>
                </li>

                {{-- Halaman Tentang SPK --}}
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-3 text-white-50 fw-semibold {{ request()->routeIs('tentang') ? 'active text-white' : '' }}" href="{{ route('tentang') }}" style="transition: all 0.2s ease;">
                        Tentang
                    </a>
                </li>

                {{-- Menu Login jika User belum terautentikasi (Guest) --}}
                @guest
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm px-4 py-2 fw-bold text-success border-0 shadow-sm" style="border-radius: 8px;">
                            <i class="bi bi-person-lock me-1"></i>Login Admin
                        </a>
                    </li>
                @endguest

                {{-- Menu Dashboard Admin jika yang login adalah role Admin --}}
                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('dashboardadmin') }}" class="btn btn-warning btn-sm px-4 py-2 fw-bold border-0 shadow-sm" style="border-radius: 8px;">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard Admin
                            </a>
                        </li>
                    @endif
                @endauth

            </ul>

        </div>

    </div>

</nav>

{{-- Kustomisasi Efek Transisi Navigasi --}}
<style>
    .navbar-nav .nav-link:hover {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.05);
    }
    .navbar-nav .nav-link.active {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399 !important;
    }
</style>