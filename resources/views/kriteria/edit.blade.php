@extends('layouts.admin.app')

@section('title', 'Edit Kriteria')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Edit Kriteria</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-dark py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Edit Kriteria</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria" class="form-control @error('kode_kriteria') is-invalid @enderror" value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}">
                    @error('kode_kriteria')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" class="form-control @error('nama_kriteria') is-invalid @enderror" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}">
                    @error('nama_kriteria')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Atribut Kriteria</label>
                    <select name="atribut" class="form-select @error('atribut') is-invalid @enderror">
                        <option value="">-- Pilih Atribut --</option>
                        <option value="benefit" {{ old('atribut', $kriteria->atribut) == 'benefit' ? 'selected' : '' }}>Benefit (Semakin tinggi semakin baik)</option>
                        <option value="cost" {{ old('atribut', $kriteria->atribut) == 'cost' ? 'selected' : '' }}>Cost (Semakin rendah semakin baik)</option>
                    </select>
                    @error('atribut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Update
                    </button>
                    <a href="{{ route('kriteria.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection