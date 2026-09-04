{{-- Navigasi Utama --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: rgba(6, 78, 59, 0.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 16px 0; z-index: 1030;">

    <div class="container">

        {{-- Logo / Brand --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-extrabold fs-4" href="{{ route('dashboard') }}" style="letter-spacing: -0.5px; font-weight: 800;">
            <span style="background: linear-gradient(135deg, #34d399, #10b981); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                <i class="bi bi-leaf-fill me-1"></i>SPK Rekomendasi Pestisida
            </span>
        </a>

        {{-- Tombol Toggle Menu (Mobile) --}}
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navigasi --}}
        <div class="collapse navbar-collapse" id="navbarUser">
            <ul class="navbar-nav ms-auto align-items-center gap-1">

                {{-- Menu Beranda --}}
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('dashboard') ? 'text-white fw-bold active' : 'text-white-50' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>

                {{-- Menu AI Assistant --}}
                <li class="nav-item">
                    <a class="nav-link px-3 d-flex align-items-center gap-1 {{ request()->routeIs('ai.assistant') ? 'text-white fw-bold active' : 'text-white-50' }}" href="{{ route('ai.assistant') }}" style="position: relative;">
                        <i class="bi bi-robot text-warning me-1"></i>
                        <span>AI Assistant</span>
                        <span class="badge bg-gradient text-dark fw-bold px-2 py-1" style="background: linear-gradient(135deg, #fef08a, #fde047); font-size: 0.65rem; border-radius: 6px;">AI</span>
                    </a>
                </li>

                {{-- Menu Panduan / Informasi --}}
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('informasi') ? 'text-white fw-bold active' : 'text-white-50' }}" href="{{ route('informasi') }}">
                        <i class="bi bi-info-circle me-1"></i>Panduan
                    </a>
                </li>

                @guest
                    {{-- Tombol Login Admin jika belum login --}}
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm px-4 py-2 fw-bold text-success border-0 shadow-sm" style="border-radius: 8px;">
                            <i class="bi bi-person-lock me-1"></i>Login Admin
                        </a>
                    </li>
                @endguest

                @auth
                    @if(auth()->user()->role === 'admin')
                        {{-- Tombol ke Panel Admin jika sudah login sebagai admin --}}
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('dashboardadmin') }}" class="btn btn-warning btn-sm px-4 py-2 fw-bold border-0 shadow-sm" style="border-radius: 8px;">
                                <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                            </a>
                        </li>
                    @endif
                @endauth

            </ul>
        </div>

    </div>

</nav>