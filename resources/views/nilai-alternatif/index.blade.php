@extends('layouts.admin.app')

@section('title', 'Nilai Alternatif')

@section('content')

<div class="container-fluid">

    <div class="row mb-3 align-items-center">
        <div class="col-md-8">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Nilai Alternatif (Matriks Keputusan)</h4>
            <p class="text-muted mb-0">Kelola dan sesuaikan nilai performa untuk setiap alternatif pestisida pada masing-masing kriteria (C1 s/d C6). Nilai ini menjadi dasar utama perhitungan matriks TOPSIS.</p>
        </div>
        <div class="col-md-4 text-md-end mt-2 mt-md-0">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
                <i class="bi bi-layers me-1"></i> Total Alternatif: {{ $alternatif->count() }} Pestisida
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Panduan Penilaian Lengkap Per Kriteria --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center" role="button" data-bs-toggle="collapse" data-bs-target="#panduanKriteriaCollapse" aria-expanded="true">
            <h6 class="mb-0 fw-bold"><i class="bi bi-info-circle-fill me-2 text-warning"></i>Panduan & Rubrik Penilaian Sesuai Kriteria (C1 - C6)</h6>
            <span class="badge bg-secondary"><i class="bi bi-chevron-down"></i> Buka/Tutup Panduan</span>
        </div>
        <div class="collapse show" id="panduanKriteriaCollapse">
            <div class="card-body bg-light">
                <div class="row g-3">
                    {{-- C1 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-danger border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-danger">C1</span>
                                <span class="badge bg-danger-subtle text-danger fw-bold">Cost</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Harga Produk</h6>
                            <p class="text-muted small mb-2">Semakin murah nilainya semakin kecil (TOPSIS meminimalkan cost):</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>1.0 - 1.5:</strong> Sangat Murah (&lt; Rp 40.000)</li>
                                <li><strong>2.0 - 2.5:</strong> Murah / Ekonomis (Rp 40k - 70k)</li>
                                <li><strong>3.0 - 3.5:</strong> Sedang / Menengah (Rp 70k - 110k)</li>
                                <li><strong>4.0 - 4.5:</strong> Mahal (Rp 110k - 160k)</li>
                                <li><strong>5.0:</strong> Sangat Mahal (&gt; Rp 160.000)</li>
                            </ul>
                        </div>
                    </div>

                    {{-- C2 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-success border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success">C2</span>
                                <span class="badge bg-success-subtle text-success fw-bold">Benefit</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Efektivitas Pengendalian</h6>
                            <p class="text-muted small mb-2">Daya basmi, kecepatan knockdown, & daya lindung sistemik:</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>1.0 - 2.0:</strong> Rendah / Kurang responsif</li>
                                <li><strong>3.0 - 3.5:</strong> Cukup / Standar hama umum</li>
                                <li><strong>4.0 - 4.5:</strong> Tinggi / Cepat melumpuhkan</li>
                                <li><strong>4.8 - 5.0:</strong> Sangat Tinggi / Bahan aktif ganda / spesialis resisten</li>
                            </ul>
                        </div>
                    </div>

                    {{-- C3 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-primary border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">C3</span>
                                <span class="badge bg-primary-subtle text-primary fw-bold">Benefit</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Keamanan Pengguna</h6>
                            <p class="text-muted small mb-2">Tingkat toksisitas akut bagi petani & aplikator:</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>2.0 - 2.5:</strong> Toksik Tinggi (Bau menyengat / APD ketat)</li>
                                <li><strong>3.0 - 3.5:</strong> Sedang (Iritasi ringan kulit/mata)</li>
                                <li><strong>4.0 - 4.5:</strong> Aman (WHO Kelas III / Label biru/hijau)</li>
                                <li><strong>4.8 - 5.0:</strong> Sangat Aman (Bio-pestisida / Hayati alami)</li>
                            </ul>
                        </div>
                    </div>

                    {{-- C4 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-info border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-info text-dark">C4</span>
                                <span class="badge bg-info-subtle text-info fw-bold">Benefit</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Dampak Lingkungan</h6>
                            <p class="text-muted small mb-2">Kelestarian musuh alami sawah, lebah, & fauna air:</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>2.0 - 2.5:</strong> Berdampak (Toksik ikan / lebah)</li>
                                <li><strong>3.0 - 3.5:</strong> Cukup Ramah (Degradasi standar)</li>
                                <li><strong>4.0 - 4.5:</strong> Ramah & Selektif musuh alami</li>
                                <li><strong>4.8 - 5.0:</strong> Sangat Ramah Lingkungan / Organik</li>
                            </ul>
                        </div>
                    </div>

                    {{-- C5 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-warning border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-warning text-dark">C5</span>
                                <span class="badge bg-warning-subtle text-dark fw-bold">Benefit</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Ketersediaan di Pasaran</h6>
                            <p class="text-muted small mb-2">Kemudahan memperoleh produk di kios pertanian desa:</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>2.0 - 3.0:</strong> Terbatas di distributor tertentu</li>
                                <li><strong>3.5 - 4.0:</strong> Cukup Tersedia di toko tani menengah</li>
                                <li><strong>4.5 - 5.0:</strong> Sangat Mudah Ditemukan di seluruh kios tani</li>
                            </ul>
                        </div>
                    </div>

                    {{-- C6 --}}
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded shadow-sm h-100 border-start border-secondary border-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-secondary">C6</span>
                                <span class="badge bg-secondary-subtle text-secondary fw-bold">Benefit</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Kemudahan Aplikasi</h6>
                            <p class="text-muted small mb-2">Formulasi dan kepraktisan persiapan penyemprotan:</p>
                            <ul class="small text-secondary ps-3 mb-0">
                                <li><strong>3.0 - 3.5:</strong> Tepung (WP) perlu pengadukan cermat</li>
                                <li><strong>4.0 - 4.5:</strong> Cair / Butiran larut (SC / EC / SL / WG / SG)</li>
                                <li><strong>4.8 - 5.0:</strong> Sangat Praktis (Umpan blok / butiran tabur)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Matriks Keputusan Form --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap me-2"></i>Matriks Keputusan (X) Alternatif vs Kriteria</h6>
            <div class="input-group input-group-sm" style="max-width: 280px;">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" id="filterAlternatif" class="form-control border-0" placeholder="Cari nama pestisida / kode...">
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('nilai-alternatif.store') }}" method="POST" id="formNilaiAlternatif">
                @csrf

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-hover align-middle" id="tableNilaiAlternatif">
                        <thead class="table-light text-center align-middle">
                            <tr>
                                <th width="24%" class="text-start">Alternatif / Pestisida</th>
                                @foreach($kriteria as $item)
                                    <th width="12%">
                                        <span class="d-block fw-bold text-success">{{ $item->kode_kriteria }}</span>
                                        <small class="text-dark d-block fw-semibold">{{ $item->nama_kriteria }}</small>
                                        <span class="badge {{ $item->atribut == 'cost' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} fs-xs border">
                                            {{ ucfirst($item->atribut) }}
                                        </span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatif as $alt)
                                <tr class="row-alternatif" data-search="{{ strtolower($alt->kode_alternatif . ' ' . $alt->nama_pestisida . ' ' . $alt->jenis_pestisida . ' ' . $alt->bahan_aktif) }}">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary-subtle text-dark fw-bold px-2 py-1">{{ $alt->kode_alternatif }}</span>
                                            <div>
                                                <strong class="d-block text-dark">{{ $alt->nama_pestisida }}</strong>
                                                <small class="text-muted d-block">
                                                    {{ $alt->jenis_pestisida }} &bull; {{ Str::limit($alt->bahan_aktif, 28) }}
                                                    @if($alt->harga)
                                                        &bull; <strong class="text-success">Rp{{ number_format($alt->harga, 0, ',', '.') }}</strong>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    @foreach($kriteria as $krit)
                                        @php
                                            $nilaiObj = $nilaiAlternatif->get($alt->id . '_' . $krit->id);
                                            $currentVal = $nilaiObj ? (float)$nilaiObj->nilai : '';
                                        @endphp
                                        <td>
                                            <input type="number" 
                                                   step="0.1" 
                                                   min="0" 
                                                   max="10" 
                                                   class="form-control form-control-sm text-center fw-bold border-success-subtle input-nilai" 
                                                   name="nilai[{{ $alt->id }}][{{ $krit->id }}]" 
                                                   value="{{ $currentVal }}" 
                                                   required 
                                                   placeholder="0.0">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="text-muted small"><i class="bi bi-info-circle me-1"></i> Perubahan nilai akan langsung mempengaruhi hasil perangkingan TOPSIS di Rekomendasi Objektif dan Subjektif.</span>
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check-circle me-1"></i> Simpan Matriks Keputusan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('filterAlternatif');
    const tableRows = document.querySelectorAll('.row-alternatif');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            tableRows.forEach(row => {
                const searchData = row.getAttribute('data-search') || '';
                if (searchData.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

@endsection