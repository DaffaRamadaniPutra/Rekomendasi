@extends('layouts.admin.app')

@section('title', 'Edit Varietas Padi')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Edit Varietas Padi: {{ $varietas->nama_varietas }}</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Edit Varietas</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('varietas.update', $varietas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Varietas <span class="text-danger">*</span></label>
                        <input type="text" name="kode_varietas" class="form-control @error('kode_varietas') is-invalid @enderror" value="{{ old('kode_varietas', $varietas->kode_varietas) }}" required>
                        @error('kode_varietas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nama Varietas Padi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_varietas" class="form-control @error('nama_varietas') is-invalid @enderror" value="{{ old('nama_varietas', $varietas->nama_varietas) }}" required>
                        @error('nama_varietas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Deskripsi / Keterangan Agronomi</label>
                    <textarea name="keterangan" rows="4" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $varietas->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Perbarui Varietas
                    </button>
                    <a href="{{ route('varietas.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
