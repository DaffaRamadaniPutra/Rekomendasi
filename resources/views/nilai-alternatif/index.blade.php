@extends('layouts.admin.app')

@section('title', 'Nilai Alternatif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Nilai Alternatif (Matriks Keputusan)</h4>
            <p class="text-muted">Masukkan nilai performa untuk setiap alternatif pestisida pada masing-masing kriteria. Nilai ini akan digunakan dalam perhitungan TOPSIS.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap me-2"></i>Matriks Keputusan (X)</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('nilai-alternatif.store') }}" method="POST">
                @csrf

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="20%" class="text-start">Alternatif / Pestisida</th>
                                @foreach($kriteria as $item)
                                    <th>
                                        <span class="d-block fw-bold text-success">{{ $item->kode_kriteria }}</span>
                                        <small class="text-muted">{{ $item->nama_kriteria }}</small>
                                        <br>
                                        <span class="badge bg-secondary-subtle text-dark fs-xs">{{ ucfirst($item->atribut) }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatif as $alt)
                                <tr>
                                    <td>
                                        <strong>{{ $alt->nama_pestisida }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $alt->kode_alternatif }}</small>
                                    </td>
                                    @foreach($kriteria as $krit)
                                        @php
                                            $nilai = $nilaiAlternatif
                                                ->where('alternatif_id', $alt->id)
                                                ->where('kriteria_id', $krit->id)
                                                ->first();
                                        @endphp
                                        <td>
                                            <input type="number" step="0.01" min="0" max="100" class="form-control text-center border-success-subtle" name="nilai[{{ $alt->id }}][{{ $krit->id }}]" value="{{ $nilai->nilai ?? '' }}" required placeholder="0.00">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan Matriks Keputusan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Keterangan Skala Nilai --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-dark text-white py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Panduan Penilaian Alternatif</h6>
        </div>
        <div class="card-body">
            <p class="text-muted">Gunakan skala penilaian berikut untuk mengisi nilai performa setiap alternatif terhadap kriteria:</p>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light text-center">
                        <span class="badge bg-danger fs-6 mb-2">1</span>
                        <h6 class="fw-bold mb-0">Sangat Rendah / Buruk</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light text-center">
                        <span class="badge bg-warning text-dark fs-6 mb-2">3</span>
                        <h6 class="fw-bold mb-0">Cukup / Sedang</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border rounded bg-light text-center">
                        <span class="badge bg-success fs-6 mb-2">5</span>
                        <h6 class="fw-bold mb-0">Sangat Tinggi / Baik</h6>
                    </div>
                </div>
            </div>
            <p class="text-muted small mt-3 mb-0"><i class="bi bi-info-circle-fill text-success"></i> Anda juga dapat menggunakan nilai desimal (seperti 2.5, 4.2) jika dibutuhkan tingkat ketelitian yang lebih presisi.</p>
        </div>
    </div>

</div>

@endsection