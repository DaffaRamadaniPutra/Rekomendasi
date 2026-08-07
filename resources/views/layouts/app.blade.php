<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bagian Title Halaman Web --}}
    <title>
        @yield('title', 'SPK Pestisida') | SPK Pemilihan Pestisida Padi
    </title>

    {{-- Font Plus Jakarta Sans dari Google Fonts untuk tipografi premium --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS Bootstrap 5 Framework --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Kumpulan Ikon Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Gaya CSS Kustom Utama --}}
    <style>
        :root {
            /* Variabel Warna Tema Emerald Green (Representasi Pertanian Padi Digital) */
            --primary-green: #10b981; /* Hijau Utama */
            --primary-hover: #059669; /* Warna Hover Hijau */
            --dark-green: #064e3b; /* Hijau Gelap */
            --light-green: #ecfdf5; /* Hijau Sangat Terang */
            --accent-green: #34d399; /* Hijau Mint */
            --soft-bg: #f8fafc; /* Latar Belakang Abu-abu Sangat Lembut (Slate-50) */
            --text-dark: #0f172a; /* Warna Teks Utama (Slate-900) */
            --text-muted: #64748b; /* Warna Teks Redup (Slate-500) */
            --border-color: #e2e8f0; /* Warna Border Default (Slate-200) */
            
            /* Konfigurasi Bayangan (Shadow) Kartu */
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.03), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            --card-shadow-hover: 0 20px 25px -5px rgba(16, 185, 129, 0.08), 0 10px 10px -6px rgba(16, 185, 129, 0.04);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--soft-bg);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        main {
            flex: 1;
        }

        /* Desain Scrollbar Kustom */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Desain Banner Utama (Hero Section) */
        .hero {
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
            border-radius: 24px;
            padding: 48px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(16, 185, 129, 0.08);
            position: relative;
            overflow: hidden;
        }

        /* Hiasan Efek Lingkaran Glow di Belakang Hero */
        .hero::after {
            content: '';
            position: absolute;
            top: -20%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, transparent 70%);
            z-index: 1;
            pointer-events: none;
        }

        /* Desain Kartu (Cards) Premium */
        .card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Efek Hover Mengangkat Kartu */
        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(16, 185, 129, 0.2);
        }

        .card-header {
            border-bottom: 1px solid var(--border-color);
        }

        /* Gaya Kartu Glassmorphism (Tembus Pandang) */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        /* Tombol Premium */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }

        /* Tombol Sukses (Hijau) */
        .btn-success {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .btn-success:hover, .btn-success:focus, .btn-success:active {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        /* Tombol Outline (Garis Saja) */
        .btn-outline-success {
            color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .btn-outline-success:hover {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            color: #ffffff;
        }

        /* Tombol Peringatan (Kuning/Emas) */
        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
        }

        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        }

        .text-success-custom {
            color: var(--primary-green);
        }

        /* Gaya Badge Indikator Kustom */
        .badge {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
        }

        /* Gaya Form Input & Dropdown */
        .form-select, .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
        }

        /* Efek Focus Glow pada Input */
        .form-select:focus, .form-control:focus {
            border-color: var(--accent-green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
    </style>

    {{-- Penampung file CSS tambahan dari child view --}}
    @stack('styles')

</head>

<body>

    {{-- Navigasi Navbar Halaman Atas --}}
    @include('layouts.navbar')

    {{-- Konten Utama Halaman Web --}}
    <main class="py-5">

        @yield('content')

    </main>

    {{-- Footer Bawah Halaman Web --}}
    @include('layouts.footer')

    {{-- Javascript Bootstrap 5 Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Penampung file JS tambahan dari child view --}}
    @stack('scripts')

</body>

</html>