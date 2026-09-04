@extends('layouts.admin.app')

@section('title', 'Tambah Relasi Varietas - OPT')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Tambah Relasi Varietas Padi ↔ OPT</h4>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Form Pemetaan Varietas dengan OPT</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('varietas-opt.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Varietas Padi <span class="text-danger">*</span></label>
                        <select name="varietas_id" class="form-select @error('varietas_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Varietas Padi --</option>
                            @foreach($varietasList as $v)
                                <option value="{{ $v->id }}" {{ old('varietas_id') == $v->id ? 'selected' : '' }}>
                                    {{ $v->kode_varietas }} - {{ $v->nama_varietas }}
                                </option>
                            @endforeach
                        </select>
                        @error('varietas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Sasaran OPT (Hama/Penyakit) <span class="text-danger">*</span></label>
                        <select name="opt_id" class="form-select @error('opt_id') is-invalid @enderror" required>
                            <option value="">-- Pilih OPT --</option>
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

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Status Hubungan / Ketahanan <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="dapat terserang" {{ old('status') == 'dapat terserang' ? 'selected' : '' }}>Dapat Terserang (Umum)</option>
                            <option value="dilaporkan terserang" {{ old('status') == 'dilaporkan terserang' ? 'selected' : '' }}>Dilaporkan Terserang</option>
                            <option value="rentan" {{ old('status') == 'rentan' ? 'selected' : '' }}>Rentan (Sangat Berisiko)</option>
                            <option value="agak tahan" {{ old('status') == 'agak tahan' ? 'selected' : '' }}>Agak Tahan (Toleran)</option>
                            <option value="tahan" {{ old('status') == 'tahan' ? 'selected' : '' }}>Tahan (Resisten)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Keterangan / Catatan Khusus</label>
                        <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Tahan HDB patotipe III, rentan wereng coklat biotipe 3">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Sumber Referensi / Bukti Ilmiah</label>
                        <input type="text" name="sumber_referensi" class="form-control @error('sumber_referensi') is-invalid @enderror" value="{{ old('sumber_referensi') }}" placeholder="Contoh: Deskripsi Varietas Balitbangtan / BPP Mandirancan">
                        @error('sumber_referensi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Relasi
                    </button>
                    <a href="{{ route('varietas-opt.index') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
