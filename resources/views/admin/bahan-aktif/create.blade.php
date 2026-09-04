@extends('layouts.admin.app')

@section('title', 'Tambah Bahan Aktif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Tambah Bahan Aktif Baru</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Form Tambah Bahan Aktif</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('bahan-aktif.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Bahan Aktif</label>
                        <input type="text" name="kode_bahan_aktif" class="form-control @error('kode_bahan_aktif') is-invalid @enderror" value="{{ old('kode_bahan_aktif') }}" placeholder="Contoh: BA01 (Opsional)">
                        @error('kode_bahan_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nama Bahan Aktif <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bahan_aktif" class="form-control @error('nama_bahan_aktif') is-invalid @enderror" value="{{ old('nama_bahan_aktif') }}" placeholder="Contoh: Klorantraniliprol" required>
                        @error('nama_bahan_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Keterangan / Golongan Kimiawi / Cara Kerja</label>
                    <textarea name="keterangan" rows="4" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Insektisida sistemik golongan diamida antranilat, bekerja sebagai racun lambung">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Bahan Aktif
                    </button>
                    <a href="{{ route('bahan-aktif.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
