<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Judul Halaman Panel Admin --}}
    <title>
        @yield('title') | SPK Pestisida Admin
    </title>

    {{-- Font Plus Jakarta Sans dari Google Fonts untuk tampilan premium --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Kumpulan Ikon Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- CSS Kustom Khusus Panel Admin --}}
    <style>
        :root {
            /* Variabel Warna Khusus Panel Admin (Emerald Deep-Green) */
            --admin-green: #064e3b; /* Hijau Utama Admin (Emerald-900) */
            --admin-dark-green: #022c22; /* Hijau Gelap Admin (Emerald-955) */
            --admin-light-green: #ecfdf5; /* Hijau Terang Admin (Emerald-50) */
            --admin-accent-green: #10b981; /* Aksen Hijau Terang (Emerald-500) */
            --admin-accent-hover: #059669; /* Hover Aksen Hijau (Emerald-600) */
            --soft-bg: #f8fafc; /* Latar Belakang Area Konten (Slate-50) */
            --text-dark: #0f172a; /* Warna Teks Utama (Slate-900) */
            --text-muted: #64748b; /* Warna Teks Keterangan (Slate-500) */
            --border-color: #e2e8f0; /* Warna Border Default (Slate-200) */
            
            /* Bayangan (Shadow) untuk Card di Admin Panel */
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --card-shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--soft-bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Container Pembungkus Sidebar */
        .sidebar-container {
            background: linear-gradient(180deg, var(--admin-green) 10%, var(--admin-dark-green) 100%);
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
            min-height: 100vh;
        }

        /* Desain Menu Link Navigasi Sidebar */
        .sidebar a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            font-size: 0.9rem;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0 8px 8px 0;
            margin-right: 12px;
        }

        /* Efek Hover Menu Sidebar */
        .sidebar a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(4px);
        }

        /* Menu Sidebar Aktif */
        .sidebar a.active-link {
            color: #ffffff;
            background: rgba(16, 185, 129, 0.15);
            border-left-color: var(--admin-accent-green);
            font-weight: 600;
        }

        /* Pembungkus Area Konten Utama */
        .content-area {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Desain Kartu (Card) di Admin Panel */
        .card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
        }

        /* Desain Tombol Panel Admin */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }

        /* Tombol Sukses Admin (Emerald Green) */
        .btn-success {
            background-color: var(--admin-accent-green);
            border-color: var(--admin-accent-green);
        }

        .btn-success:hover {
            background-color: var(--admin-accent-hover);
            border-color: var(--admin-accent-hover);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
        }

        /* Desain Tabel Data Master */
        .table {
            border-color: var(--border-color);
        }

        .table th {
            font-weight: 700;
            color: var(--text-dark);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            background-color: #f8fafc !important;
        }

        /* Form Input Panel Admin */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            padding: 10px 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--admin-accent-green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        /* Penyesuaian Responsif Layar Kecil (Mobile) */
        @media (max-width: 767.98px) {
            .sidebar-container {
                min-height: auto;
                height: 100%;
                width: 280px;
            }
        }
    </style>

    {{-- Penampung File CSS Tambahan dari Child View --}}
    @stack('styles')
</head>

<body>

<div class="container-fluid">
    <div class="row">
        {{-- Sidebar Panel Navigasi Kiri (Responsif Offcanvas di layar kecil) --}}
        <div class="col-md-3 col-lg-2 p-0 sidebar-container offcanvas-md offcanvas-start" id="sidebarMenu" tabindex="-1" aria-labelledby="sidebarMenuLabel">
            @include('layouts.admin.sidebar')
        </div>

        {{-- Area Pembungkus Konten Kanan --}}
        <div class="col-md-9 col-lg-10 p-0 content-area">
            {{-- Navbar Atas Panel Admin --}}
            @include('layouts.admin.navbar')

            {{-- Tempat Meletakkan Konten Halaman Admin --}}
            <main class="p-4 flex-grow-1">
                @yield('content')
            </main>

            {{-- Footer Bawah Panel Admin --}}
            @include('layouts.admin.footer')
        </div>
    </div>
</div>

{{-- Javascript Bootstrap 5 bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Penampung File JS Tambahan dari Child View --}}
@stack('scripts')

</body>
</html>