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
        /* SweetAlert2 Custom Theme (Emerald Agriculture Theme) */
        .swal2-popup {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            border-radius: 20px !important;
            padding: 24px !important;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.12), 0 10px 15px -5px rgba(0, 0, 0, 0.04) !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
        }

        .swal2-title {
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            color: #0f172a !important;
            letter-spacing: -0.3px !important;
            margin-bottom: 8px !important;
        }

        .swal2-html-container {
            font-size: 0.93rem !important;
            color: #475569 !important;
            line-height: 1.6 !important;
        }

        .swal2-icon {
            border-width: 3px !important;
            margin-top: 10px !important;
            margin-bottom: 15px !important;
            transform: scale(0.9);
        }

        .swal2-icon.swal2-success {
            border-color: #10b981 !important;
            color: #10b981 !important;
        }

        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(16, 185, 129, 0.3) !important;
        }

        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #10b981 !important;
        }

        .swal2-icon.swal2-warning {
            border-color: #f59e0b !important;
            color: #f59e0b !important;
        }

        .swal2-icon.swal2-error {
            border-color: #ef4444 !important;
            color: #ef4444 !important;
        }

        .swal2-icon.swal2-info {
            border-color: #0ea5e9 !important;
            color: #0ea5e9 !important;
        }

        .swal2-actions {
            gap: 12px !important;
            margin-top: 24px !important;
        }

        .swal2-actions button {
            border-radius: 10px !important;
            font-weight: 600 !important;
            font-size: 0.92rem !important;
            padding: 10px 22px !important;
            transition: all 0.2s ease !important;
        }

        .swal2-styled.swal2-confirm {
            background-color: #10b981 !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
        }

        .swal2-styled.swal2-confirm:hover {
            background-color: #059669 !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35) !important;
        }

        .swal2-styled.swal2-cancel {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border: 1px solid #cbd5e1 !important;
        }

        .swal2-styled.swal2-cancel:hover {
            background-color: #e2e8f0 !important;
            color: #1e293b !important;
        }

        /* Toast Notification */
        .swal2-toast {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important;
            border-radius: 14px !important;
            padding: 12px 18px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
        }

        .swal2-toast .swal2-title {
            font-size: 0.95rem !important;
            font-weight: 600 !important;
        }

        .swal2-timer-progress-bar {
            background: #10b981 !important;
        }
    </style>

    {{-- SweetAlert2 CSS CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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

{{-- SweetAlert2 JS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Inisialisasi SweetAlert2 Helper & Listener Flash Session --}}
<script>
    // Mixin Toast Kustom
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });
    window.Toast = Toast;

    // Helper Dialog Konfirmasi Hapus
    window.confirmDelete = function(formOrEvent, customTitle = 'Apakah Anda yakin?', customText = 'Data yang dihapus tidak dapat dikembalikan!') {
        let form;
        if (formOrEvent instanceof Event) {
            formOrEvent.preventDefault();
            form = formOrEvent.target.closest('form');
        } else {
            form = formOrEvent;
        }

        Swal.fire({
            title: customTitle,
            text: customText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-trash3-fill me-1"></i> Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 fw-semibold shadow-sm',
                cancelButton: 'btn btn-light px-4 py-2 fw-semibold border'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed && form) {
                form.submit();
            }
        });
        return false;
    };

    // Otomatis tangani form dengan class 'form-delete' atau atribut 'data-confirm'
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('form[data-confirm], form.form-delete').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const title = form.getAttribute('data-title') || 'Konfirmasi Hapus';
                const text = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
                window.confirmDelete(form, title, text);
            });
        });
    });
</script>

{{-- Flash Alerts via SweetAlert2 --}}
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: '{{ session('error') }}',
                confirmButtonText: 'Tutup',
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2'
                },
                buttonsStyling: false
            });
        });
    </script>
@endif

@if(session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Toast.fire({
                icon: 'warning',
                title: '{{ session('warning') }}'
            });
        });
    </script>
@endif

@if(session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Toast.fire({
                icon: 'info',
                title: '{{ session('info') }}'
            });
        });
    </script>
@endif

{{-- Penampung File JS Tambahan dari Child View --}}
@stack('scripts')

</body>
</html>