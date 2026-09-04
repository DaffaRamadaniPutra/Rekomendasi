@extends('layouts.admin.app')

@section('title', 'Tambah Relasi Pestisida - OPT')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Tambah Pemetaan Pestisida ↔ Sasaran OPT</h4>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Form Relasi Pestisida dengan OPT</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('pestisida-opt.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Produk Pestisida (Alternatif) <span class="text-danger">*</span></label>
                        <select name="alternatif_id" class="form-select @error('alternatif_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Produk Pestisida --</option>
                            @foreach($alternatifs as $alt)
                                <option value="{{ $alt->id }}" {{ old('alternatif_id') == $alt->id ? 'selected' : '' }}>
                                    {{ $alt->kode_alternatif }} - {{ $alt->nama_pestisida }} ({{ $alt->jenis_pestisida }})
                                </option>
                            @endforeach
                        </select>
                        @error('alternatif_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Sasaran Hama / Penyakit (OPT) <span class="text-danger">*</span></label>
                        <select name="opt_id" class="form-select @error('opt_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Sasaran OPT --</option>
                            @foreach($opts as $opt)
                                <option value="{{ $opt->id }}" {{ old('opt_id') == $opt->id ? 'selected' : '' }}>
                                    [{{ $opt->jenis_opt }}] {{ $opt->kode_opt }} - {{ $opt->nama_opt }}
                                </option>
                            @endforeach
                        </select>
                        @error('opt_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Keterangan Tambahan (Dosis spesifik / Cara Aplikasi)</label>
                    <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Aplikasi saat intensitas serangan sundep mencapai ambang kendali">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Relasi
                    </button>
                    <a href="{{ route('pestisida-opt.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
