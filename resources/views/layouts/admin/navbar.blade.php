{{-- Navbar Bagian Atas Panel Admin --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3 shadow-xs" style="z-index: 1000; border-color: #f1f5f9;">

    <div class="container-fluid px-4">

        <div class="d-flex align-items-center">
            {{-- Tombol Toggle Sidebar (Hanya Muncul di Mobile/Layar Kecil) --}}
            <button class="btn btn-outline-success d-md-none me-3 p-2 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="bi bi-list fs-5"></i>
            </button>
            
            {{-- Brand Logo Admin Panel --}}
            <span class="navbar-brand fw-extrabold text-success fs-5 mb-0" style="letter-spacing: -0.5px; font-weight: 800;">
                <i class="bi bi-gear-fill me-1"></i>SPK Pestisida Panel
            </span>
        </div>

        {{-- Tombol Toggle Menu Responsif --}}
        <button class="navbar-toggler border-0 p-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Bagian Info Pengguna & Logout --}}
        <div class="collapse navbar-collapse" id="navbarAdmin">

            <ul class="navbar-nav ms-auto align-items-center gap-3">

                @auth

                    {{-- Menampilkan Nama Admin yang Sedang Login --}}
                    <li class="nav-item py-2 py-lg-0">
                        <span class="badge bg-success-subtle text-success px-3 py-2 border border-success-subtle d-flex align-items-center gap-2" style="font-size: 0.85rem; border-radius: 30px;">
                            <i class="bi bi-person-circle fs-6"></i>
                            <span>{{ auth()->user()->name }}</span>
                        </span>
                    </li>

                    {{-- Tombol Logout --}}
                    <li class="nav-item">

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">

                            @csrf

                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 py-2 fw-semibold d-flex align-items-center gap-1" style="border-radius: 8px;">

                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>

                            </button>

                        </form>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>