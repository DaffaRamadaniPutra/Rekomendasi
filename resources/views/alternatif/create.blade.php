@extends('layouts.admin.app')

@section('title', 'Tambah Alternatif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Tambah Alternatif Pestisida</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Form Tambah Alternatif</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('alternatif.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kode Alternatif</label>
                        <input type="text" name="kode_alternatif" class="form-control @error('kode_alternatif') is-invalid @enderror" value="{{ old('kode_alternatif') }}" placeholder="Contoh: A1">
                        @error('kode_alternatif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Pestisida</label>
                        <input type="text" name="nama_pestisida" class="form-control @error('nama_pestisida') is-invalid @enderror" value="{{ old('nama_pestisida') }}" placeholder="Contoh: Virtako 300SC">
                        @error('nama_pestisida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis Pestisida</label>
                        <select name="jenis_pestisida" class="form-select @error('jenis_pestisida') is-invalid @enderror">
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Insektisida" {{ old('jenis_pestisida') == 'Insektisida' ? 'selected' : '' }}>Insektisida (Hama Serangga)</option>
                            <option value="Fungisida" {{ old('jenis_pestisida') == 'Fungisida' ? 'selected' : '' }}>Fungisida (Jamur/Cendawan)</option>
                            <option value="Herbisida" {{ old('jenis_pestisida') == 'Herbisida' ? 'selected' : '' }}>Herbisida (Gulma/Rumput)</option>
                            <option value="Bakterisida" {{ old('jenis_pestisida') == 'Bakterisida' ? 'selected' : '' }}>Bakterisida (Bakteri)</option>
                            <option value="Rodentisida" {{ old('jenis_pestisida') == 'Rodentisida' ? 'selected' : '' }}>Rodentisida (Tikus)</option>
                        </select>
                        @error('jenis_pestisida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Bahan Aktif</label>
                        <input type="text" name="bahan_aktif" class="form-control @error('bahan_aktif') is-invalid @enderror" value="{{ old('bahan_aktif') }}" placeholder="Contoh: Klorantraniliprol 100 g/l">
                        @error('bahan_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Sasaran Hama / Penyakit</label>
                        <input type="text" name="sasaran_hama_penyakit" class="form-control @error('sasaran_hama_penyakit') is-invalid @enderror" value="{{ old('sasaran_hama_penyakit') }}" placeholder="Contoh: Penggerek Batang, Wereng Coklat (pisahkan dengan koma)">
                        @error('sasaran_hama_penyakit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Produsen / Distributor</label>
                        <input type="text" name="produsen" class="form-control @error('produsen') is-invalid @enderror" value="{{ old('produsen') }}" placeholder="Contoh: Syngenta">
                        @error('produsen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Dosis Penggunaan</label>
                        <input type="text" name="dosis" class="form-control @error('dosis') is-invalid @enderror" value="{{ old('dosis') }}" placeholder="Contoh: 100-150 atau 1-2">
                        @error('dosis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Satuan Dosis</label>
                        <select name="satuan" class="form-select @error('satuan') is-invalid @enderror">
                            <option value="ml/l" {{ old('satuan') == 'ml/l' ? 'selected' : '' }}>ml/l (mili liter per liter)</option>
                            <option value="g/l" {{ old('satuan') == 'g/l' ? 'selected' : '' }}>g/l (gram per liter)</option>
                            <option value="kg/ha" {{ old('satuan') == 'kg/ha' ? 'selected' : '' }}>kg/ha (kilogram per hektar)</option>
                            <option value="ml/ha" {{ old('satuan') == 'ml/ha' ? 'selected' : '' }}>ml/ha (mili liter per hektar)</option>
                        </select>
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Keterangan / Deskripsi</label>
                    <textarea name="keterangan" rows="4" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Masukkan keterangan tambahan mengenai pestisida">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                    <a href="{{ route('alternatif.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection