@extends('layouts.admin.app')

@section('title', 'Edit Alternatif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Edit Alternatif Pestisida: {{ $alternatif->nama_pestisida }}</h4>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Form Edit Alternatif Pestisida</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('alternatif.update', $alternatif->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kode Alternatif <span class="text-danger">*</span></label>
                        <input type="text" name="kode_alternatif" class="form-control @error('kode_alternatif') is-invalid @enderror" value="{{ old('kode_alternatif', $alternatif->kode_alternatif) }}" required>
                        @error('kode_alternatif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Pestisida (Merek) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pestisida" class="form-control @error('nama_pestisida') is-invalid @enderror" value="{{ old('nama_pestisida', $alternatif->nama_pestisida) }}" required>
                        @error('nama_pestisida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jenis Pestisida <span class="text-danger">*</span></label>
                        <select name="jenis_pestisida" class="form-select @error('jenis_pestisida') is-invalid @enderror" required>
                            <option value="Insektisida" {{ old('jenis_pestisida', $alternatif->jenis_pestisida) == 'Insektisida' ? 'selected' : '' }}>Insektisida (Hama Serangga)</option>
                            <option value="Fungisida" {{ old('jenis_pestisida', $alternatif->jenis_pestisida) == 'Fungisida' ? 'selected' : '' }}>Fungisida (Jamur/Cendawan)</option>
                            <option value="Herbisida" {{ old('jenis_pestisida', $alternatif->jenis_pestisida) == 'Herbisida' ? 'selected' : '' }}>Herbisida (Gulma/Rumput)</option>
                            <option value="Bakterisida" {{ old('jenis_pestisida', $alternatif->jenis_pestisida) == 'Bakterisida' ? 'selected' : '' }}>Bakterisida (Bakteri)</option>
                            <option value="Rodentisida" {{ old('jenis_pestisida', $alternatif->jenis_pestisida) == 'Rodentisida' ? 'selected' : '' }}>Rodentisida (Tikus)</option>
                        </select>
                        @error('jenis_pestisida')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kandungan Bahan Aktif (Teks Bebas / Deskripsi)</label>
                        <input type="text" name="bahan_aktif" class="form-control @error('bahan_aktif') is-invalid @enderror" value="{{ old('bahan_aktif', $alternatif->bahan_aktif) }}">
                        @error('bahan_aktif')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Pilih Bahan Aktif dari Master --}}
                @if(isset($bahanAktifs) && $bahanAktifs->isNotEmpty())
                @php
                    $currentBaIds = $alternatif->bahanAktifs->pluck('id')->toArray();
                @endphp
                <div class="mb-3 p-3 bg-light rounded-3 border">
                    <label class="form-label fw-bold text-success d-block mb-2">
                        <i class="bi bi-capsule me-1"></i>Pilih Bahan Aktif Terdaftar (Bisa pilih lebih dari satu):
                    </label>
                    <div class="row g-2">
                        @foreach($bahanAktifs as $ba)
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="bahan_aktif_ids[]" value="{{ $ba->id }}" id="ba_{{ $ba->id }}" {{ (is_array(old('bahan_aktif_ids')) && in_array($ba->id, old('bahan_aktif_ids'))) || in_array($ba->id, $currentBaIds) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="ba_{{ $ba->id }}">
                                        <strong>{{ $ba->nama_bahan_aktif }}</strong>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Pilih Sasaran OPT dari Master --}}
                @if(isset($opts) && $opts->isNotEmpty())
                @php
                    $currentOptIds = $alternatif->opts->pluck('id')->toArray();
                @endphp
                <div class="mb-3 p-3 bg-light rounded-3 border">
                    <label class="form-label fw-bold text-danger d-block mb-2">
                        <i class="bi bi-bug-fill me-1"></i>Pilih Sasaran Hama & Penyakit (OPT) yang Efektif Dikendalikan:
                    </label>
                    <div class="row g-2">
                        @foreach($opts as $optItem)
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="opt_ids[]" value="{{ $optItem->id }}" id="opt_{{ $optItem->id }}" {{ (is_array(old('opt_ids')) && in_array($optItem->id, old('opt_ids'))) || in_array($optItem->id, $currentOptIds) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="opt_{{ $optItem->id }}">
                                        <span class="badge {{ $optItem->jenis_opt == 'Hama' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-dark' }}" style="font-size: 0.65rem;">{{ $optItem->jenis_opt }}</span>
                                        {{ $optItem->nama_opt }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Produsen / Formulator <span class="text-danger">*</span></label>
                        <input type="text" name="produsen" class="form-control @error('produsen') is-invalid @enderror" value="{{ old('produsen', $alternatif->produsen) }}" required>
                        @error('produsen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Dosis Penggunaan <span class="text-danger">*</span></label>
                        <input type="text" name="dosis" class="form-control @error('dosis') is-invalid @enderror" value="{{ old('dosis', $alternatif->dosis) }}" required>
                        @error('dosis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Satuan Dosis <span class="text-danger">*</span></label>
                        <select name="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                            <option value="ml/l" {{ old('satuan', $alternatif->satuan) == 'ml/l' ? 'selected' : '' }}>ml/l (mili liter per liter)</option>
                            <option value="g/l" {{ old('satuan', $alternatif->satuan) == 'g/l' ? 'selected' : '' }}>g/l (gram per liter)</option>
                            <option value="ml/ha" {{ old('satuan', $alternatif->satuan) == 'ml/ha' ? 'selected' : '' }}>ml/ha (mili liter per hektar)</option>
                            <option value="kg/ha" {{ old('satuan', $alternatif->satuan) == 'kg/ha' ? 'selected' : '' }}>kg/ha (kilogram per hektar)</option>
                        </select>
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Informasi Harga & Kemasan (Opsional) --}}
                <div class="mb-4 p-3 bg-light rounded-3 border">
                    <label class="form-label fw-bold text-primary d-block mb-2">
                        <i class="bi bi-tag-fill me-1"></i>Informasi Harga & Kemasan Produk (Opsional / Dapat Diperbarui Nanti)
                    </label>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Harga Produk (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">Rp</span>
                                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $alternatif->harga) }}" placeholder="Contoh: 95000" min="0" step="500">
                            </div>
                            @error('harga')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Kosongkan jika belum tersedia data harga.</small>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Ukuran Kemasan</label>
                            <input type="number" name="ukuran_kemasan" class="form-control @error('ukuran_kemasan') is-invalid @enderror" value="{{ old('ukuran_kemasan', $alternatif->ukuran_kemasan) }}" placeholder="Contoh: 100" min="0" step="any">
                            @error('ukuran_kemasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-bold">Satuan Kemasan</label>
                            <select name="satuan_kemasan" class="form-select @error('satuan_kemasan') is-invalid @enderror">
                                <option value="">-- Pilih --</option>
                                <option value="ml" {{ old('satuan_kemasan', $alternatif->satuan_kemasan) == 'ml' ? 'selected' : '' }}>ml</option>
                                <option value="L" {{ old('satuan_kemasan', $alternatif->satuan_kemasan) == 'L' ? 'selected' : '' }}>L</option>
                                <option value="g" {{ old('satuan_kemasan', $alternatif->satuan_kemasan) == 'g' ? 'selected' : '' }}>g (gram)</option>
                                <option value="kg" {{ old('satuan_kemasan', $alternatif->satuan_kemasan) == 'kg' ? 'selected' : '' }}>kg</option>
                                <option value="sachet" {{ old('satuan_kemasan', $alternatif->satuan_kemasan) == 'sachet' ? 'selected' : '' }}>sachet</option>
                            </select>
                            @error('satuan_kemasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Tanggal Update Harga</label>
                            <input type="date" name="tanggal_update_harga" class="form-control @error('tanggal_update_harga') is-invalid @enderror" value="{{ old('tanggal_update_harga', optional($alternatif->tanggal_update_harga)->format('Y-m-d') ?? date('Y-m-d')) }}">
                            @error('tanggal_update_harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Keterangan / Deskripsi Pemakaian</label>
                    <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $alternatif->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Perbarui Pestisida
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