{{-- Halaman Login Panel Admin / Pakar SPK Pestisida --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SPK Pemilihan Pestisida</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            /* Variabel Warna Utama Halaman Login */
            --primary-green: #10b981;
            --dark-green: #064e3b;
            --accent-green: #34d399;
            --soft-green: #ecfdf5;
            --neutral-dark: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Latar belakang dengan gradasi hijau pekat */
            background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #047857 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Hiasan Dekorasi Cahaya Bundar di Latar Belakang (Kiri Atas & Kanan Bawah) */
        body::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
            top: -10%;
            left: -10%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.1) 0%, transparent 70%);
            bottom: -15%;
            right: -10%;
            pointer-events: none;
        }

        /* Desain Kartu Login Efek Glassmorphic */
        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: all 0.3s ease;
        }

        /* Header Form Login */
        .login-header {
            background-color: rgba(236, 253, 245, 0.6);
            padding: 36px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        .login-header h4 {
            color: var(--dark-green);
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: #475569;
            font-size: 0.85rem;
            margin-bottom: 0;
            font-weight: 500;
        }

        /* Desain Kolom Form Control */
        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
        }

        /* Efek Focus Kolom Form Control */
        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        .input-group-text {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            color: #64748b;
        }

        /* Tombol Submit Login Admin */
        .btn-login {
            background: linear-gradient(135deg, var(--primary-green) 0%, #059669 100%);
            border: none;
            color: white;
            font-weight: 700;
            padding: 14px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        /* Link Pintasan Kembali ke Halaman Utama */
        .back-link {
            color: var(--dark-green);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .back-link:hover {
            color: var(--primary-green);
            transform: translateX(-2px);
        }
    </style>
</head>
<body>

<div class="container" style="z-index: 10;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card">
                
                {{-- Bagian Atas Card Login --}}
                <div class="login-header">
                    <div class="fs-1 text-success mb-2" style="color: var(--primary-green) !important;"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4>Login Administrator</h4>
                    <p>Sistem Pendukung Keputusan Pemilihan Pestisida</p>
                </div>

                {{-- Bagian Form Login --}}
                <div class="card-body p-4 p-md-5">
                    {{-- Alert Peringatan Gagal Login --}}
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST" novalidate>
                        @csrf

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Email Administrator</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@example.com" required style="border-radius: 0 12px 12px 0;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Input Password --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary" style="font-size: 0.85rem;">Password</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text border-end-0"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" required style="border-radius: 0 12px 12px 0;">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Tombol Masuk --}}
                        <div class="d-grid mb-2">
                            <button type="submit" class="btn btn-login shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Ke Panel
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light bg-opacity-50 border-0 py-3 text-center">
                    <a href="{{ route('dashboard') }}" class="back-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>