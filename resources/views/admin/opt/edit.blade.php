@extends('layouts.admin.app')

@section('title', 'Edit Hama & Penyakit (OPT)')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Edit OPT: {{ $opt->nama_opt }}</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Edit Data OPT</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('opt.update', $opt->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kode OPT <span class="text-danger">*</span></label>
                        <input type="text" name="kode_opt" class="form-control @error('kode_opt') is-invalid @enderror" value="{{ old('kode_opt', $opt->kode_opt) }}" required>
                        @error('kode_opt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Hama / Penyakit <span class="text-danger">*</span></label>
                        <input type="text" name="nama_opt" class="form-control @error('nama_opt') is-invalid @enderror" value="{{ old('nama_opt', $opt->nama_opt) }}" required>
                        @error('nama_opt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Jenis OPT <span class="text-danger">*</span></label>
                        <select name="jenis_opt" class="form-select @error('jenis_opt') is-invalid @enderror" required>
                            <option value="Hama" {{ old('jenis_opt', $opt->jenis_opt) == 'Hama' ? 'selected' : '' }}>Hama (Serangga, Tikus, dll)</option>
                            <option value="Penyakit" {{ old('jenis_opt', $opt->jenis_opt) == 'Penyakit' ? 'selected' : '' }}>Penyakit (Jamur, Bakteri, Virus)</option>
                        </select>
                        @error('jenis_opt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Deskripsi Gejala / Karakteristik Serangan</label>
                    <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $opt->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Perbarui Data OPT
                    </button>
                    <a href="{{ route('opt.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
