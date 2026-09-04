@extends('layouts.app')

@section('title', 'AHP User - Kuesioner Bobot Kepentingan')

@section('content')

<style>
    .ahp-scale-container {
        display: flex;
        flex-wrap: nowrap;
        justify-content: center;
        align-items: center;
        gap: 3px;
        min-width: 630px;
        padding: 5px 0;
    }

    .ahp-radio-item {
        position: relative;
    }

    .ahp-radio-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .ahp-radio-label {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid #dee2e6;
        background: #fff;
        color: #495057;
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }

    .ahp-radio-label:hover {
        transform: scale(1.15);
    }

    /* Left Side: K1 > K2 (Green) */
    .left-item .ahp-radio-label {
        border-color: rgba(25, 135, 84, 0.4);
        color: #198754;
    }
    .left-item .ahp-radio-label:hover {
        border-color: #198754;
        background-color: rgba(25, 135, 84, 0.05);
    }
    .left-item .ahp-radio-input:checked + .ahp-radio-label {
        background-color: #198754;
        border-color: #198754;
        color: #fff;
        box-shadow: 0 0 8px rgba(25, 135, 84, 0.4);
    }

    /* Center Item: K1 = K2 (Gray) */
    .center-item .ahp-radio-label {
        border-color: rgba(108, 117, 125, 0.5);
        color: #6c757d;
        background-color: #f8f9fa;
        width: 32px;
        height: 32px;
        font-size: 0.9rem;
    }
    .center-item .ahp-radio-label:hover {
        border-color: #6c757d;
        background-color: rgba(108, 117, 125, 0.1);
    }
    .center-item .ahp-radio-input:checked + .ahp-radio-label {
        background-color: #6c757d;
        border-color: #6c757d;
        color: #fff;
        box-shadow: 0 0 8px rgba(108, 117, 125, 0.4);
    }

    /* Right Side: K2 > K1 (Orange) */
    .right-item .ahp-radio-label {
        border-color: rgba(253, 126, 20, 0.4);
        color: #fd7e14;
    }
    .right-item .ahp-radio-label:hover {
        border-color: #fd7e14;
        background-color: rgba(253, 126, 20, 0.05);
    }
    .right-item .ahp-radio-input:checked + .ahp-radio-label {
        background-color: #fd7e14;
        border-color: #fd7e14;
        color: #fff;
        box-shadow: 0 0 8px rgba(253, 126, 20, 0.4);
    }
</style>

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-sliders me-1"></i>Rekomendasi Subjektif (AHP Petani Mandiri)
            </span>
            <h3 class="fw-bold text-success-custom">Kuesioner Perbandingan Kriteria Kepentingan</h3>
            <p class="text-muted">
                Tentukan tingkat kepentingan antar kriteria sesuai kondisi lahan dan preferensi prioritas Anda. Sistem akan menghitung bobot prioritas AHP dan merangking pestisida dengan TOPSIS.
            </p>

            @if(isset($selectedVarietas) && isset($selectedOpt))
                <div class="p-3 bg-light rounded-4 border border-warning-subtle d-flex flex-wrap gap-4 align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Varietas Padi Terpilih</small>
                        <strong class="text-dark"><i class="bi bi-flower1 text-success me-1"></i>{{ $selectedVarietas->nama_varietas }}</strong>
                    </div>
                    <div>
                        <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Sasaran OPT Terpilih</small>
                        <strong class="text-dark"><i class="bi bi-bug-fill text-danger me-1"></i>{{ $selectedOpt->nama_opt }} ({{ $selectedOpt->jenis_opt }})</strong>
                    </div>
                    <div>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-repeat me-1"></i>Ganti Pilihan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-header bg-warning text-dark py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap me-2"></i>Matriks Perbandingan Berpasangan (Kriteria vs Kriteria)</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('ahp.user.hitung') }}" method="POST">
                @csrf

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="22%" class="text-end">Kriteria 1</th>
                                <th width="51%">Skala Perbandingan Kepentingan (Saaty 1-9)</th>
                                <th width="22%" class="text-start">Kriteria 2</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @foreach($kriteria as $i => $k1)
                                @foreach($kriteria as $j => $k2)
                                    @if($i < $j)
                                        <tr>
                                            <td class="text-center fw-bold text-muted">{{ $no++ }}</td>
                                            <td class="text-end fw-bold text-success-custom">
                                                <span class="d-block">{{ $k1->nama_kriteria }}</span>
                                                <small class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded">{{ $k1->kode_kriteria }} ({{ $k1->atribut }})</small>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column align-items-center">
                                                    <div class="ahp-scale-container">
                                                        {{-- Sisi Kiri: K1 > K2 (Nilai 9 s/d 1) --}}
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L9" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="9.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L9" class="ahp-radio-label" title="{{ $k1->nama_kriteria }} Mutlak Lebih Penting dari {{ $k2->nama_kriteria }}">9</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L8" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="8.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L8" class="ahp-radio-label" title="Mendekati Mutlak Lebih Penting">8</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L7" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="7.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L7" class="ahp-radio-label" title="Sangat Penting">7</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L6" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="6.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L6" class="ahp-radio-label" title="Mendekati Sangat Penting">6</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L5" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="5.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L5" class="ahp-radio-label" title="Lebih Penting">5</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L4" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="4.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L4" class="ahp-radio-label" title="Mendekati Lebih Penting">4</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L3" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="3.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L3" class="ahp-radio-label" title="Sedikit Lebih Penting">3</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L2" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="2.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L2" class="ahp-radio-label" title="Mendekati Sedikit Lebih Penting">2</label>
                                                        </div>
                                                        <div class="ahp-radio-item left-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_L1" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="1.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_L1" class="ahp-radio-label" title="Sama Penting">1</label>
                                                        </div>

                                                        {{-- Tengah: Neutral (Nilai 0 -> 1.0) --}}
                                                        <div class="ahp-radio-item center-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_C0" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="1.0" class="ahp-radio-input" required checked>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_C0" class="ahp-radio-label" title="Kedua Kriteria Sama Penting">0</label>
                                                        </div>

                                                        {{-- Sisi Kanan: K2 > K1 (Nilai 1 s/d 9) --}}
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R1" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="1.0" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R1" class="ahp-radio-label" title="Sama Penting">1</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R2" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.5" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R2" class="ahp-radio-label" title="Mendekati Sedikit Lebih Penting">2</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R3" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.33333333333333" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R3" class="ahp-radio-label" title="Sedikit Lebih Penting">3</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R4" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.25" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R4" class="ahp-radio-label" title="Mendekati Lebih Penting">4</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R5" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.2" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R5" class="ahp-radio-label" title="Lebih Penting">5</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R6" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.16666666666667" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R6" class="ahp-radio-label" title="Mendekati Sangat Penting">6</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R7" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.14285714285714" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R7" class="ahp-radio-label" title="Sangat Penting">7</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R8" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.125" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R8" class="ahp-radio-label" title="Mendekati Mutlak Lebih Penting">8</label>
                                                        </div>
                                                        <div class="ahp-radio-item right-item">
                                                            <input type="radio" id="radio_{{ $k1->id }}_{{ $k2->id }}_R9" name="nilai[{{ $k1->id }}][{{ $k2->id }}]" value="0.11111111111111" class="ahp-radio-input" required>
                                                            <label for="radio_{{ $k1->id }}_{{ $k2->id }}_R9" class="ahp-radio-label" title="{{ $k2->nama_kriteria }} Mutlak Lebih Penting dari {{ $k1->nama_kriteria }}">9</label>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="d-flex justify-content-between w-100 mt-1 px-1 text-muted small" style="max-width: 630px; font-size: 0.75rem;">
                                                        <span>&larr; Lebih Penting ({{ $k1->kode_kriteria }})</span>
                                                        <span class="text-center text-secondary">Sama Penting (0)</span>
                                                        <span class="text-end">Lebih Penting ({{ $k2->kode_kriteria }}) &rarr;</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-start fw-bold text-secondary">
                                                <span class="d-block">{{ $k2->nama_kriteria }}</span>
                                                <small class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded">{{ $k2->kode_kriteria }} ({{ $k2->atribut }})</small>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                    <button type="submit" class="btn btn-warning px-5 py-3 fw-bold shadow-sm fs-6">
                        <i class="bi bi-calculator-fill me-1"></i> Hitung Bobot & Lihat Rekomendasi TOPSIS
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Keterangan Skala Saaty --}}
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header bg-dark text-white py-3 px-4" style="border-radius: 16px 16px 0 0;">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle me-2"></i>Panduan Skala Perbandingan Saaty (AHP 1-9)</h6>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="12%">Nilai</th>
                            <th>Definisi Kepentingan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td class="fw-bold text-center">1</td><td>Kedua kriteria <strong>sama pentingnya</strong> (Equal Importance).</td></tr>
                        <tr><td class="fw-bold text-center">3</td><td>Satu kriteria <strong>sedikit lebih penting</strong> dibanding kriteria lainnya (Moderate Importance).</td></tr>
                        <tr><td class="fw-bold text-center">5</td><td>Satu kriteria <strong>lebih penting</strong> dibanding kriteria lainnya (Strong Importance).</td></tr>
                        <tr><td class="fw-bold text-center">7</td><td>Satu kriteria <strong>sangat penting</strong> dibanding kriteria lainnya (Very Strong Importance).</td></tr>
                        <tr><td class="fw-bold text-center">9</td><td>Satu kriteria <strong>mutlak lebih penting</strong> (Extreme Importance).</td></tr>
                        <tr><td class="fw-bold text-center">2, 4, 6, 8</td><td>Nilai-nilai pertimbangan di antara dua penilaian yang berdekatan.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection