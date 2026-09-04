@extends('layouts.admin.app')

@section('title', 'Laporan Rekomendasi')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="fw-bold" style="color: var(--admin-accent-green, #2e7d32);">Laporan Rekomendasi Pestisida</h4>
            <p class="text-muted">Cetak dan unduh hasil perankingan alternatif pestisida terbaik berdasarkan varietas padi dan sasaran OPT.</p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white py-3 px-4">
            <h6 class="mb-0 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filter Laporan Rekomendasi</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('laporan.rekomendasi') }}" method="GET" class="row align-items-end g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Pilih Varietas Padi</label>
                    <select name="varietas_id" class="form-select">
                        <option value="">-- Semua Varietas Padi --</option>
                        @foreach($varietasList as $v)
                            <option value="{{ $v->id }}" {{ ($selectedVarietasId == $v->id) ? 'selected' : '' }}>
                                {{ $v->kode_varietas }} - {{ $v->nama_varietas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">Pilih Sasaran Hama / Penyakit (OPT) <span class="text-danger">*</span></label>
                    <select name="opt_id" class="form-select border-success-subtle" required>
                        <option value="">-- Pilih Sasaran OPT --</option>
                        @foreach($opts as $opt)
                            <option value="{{ $opt->id }}" {{ ($selectedOptId == $opt->id) ? 'selected' : '' }}>
                                [{{ $opt->jenis_opt }}] {{ $opt->kode_opt }} - {{ $opt->nama_opt }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success fw-bold flex-grow-1">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        @if($selectedOptId)
                            <a href="{{ route('laporan.rekomendasi') }}" class="btn btn-outline-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedOptId)
    {{-- Hasil Perankingan Laporan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-pdf-fill me-2"></i>Laporan Perankingan - {{ $selectedOpt->nama_opt ?? '' }}</h6>
            @if(count($ranking) > 0)
                <div class="d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-printer me-1"></i> Cetak Halaman
                    </button>
                    <a href="{{ route('laporan.rekomendasi', ['varietas_id' => $selectedVarietasId, 'opt_id' => $selectedOptId, 'download' => 1]) }}" class="btn btn-sm btn-success fw-bold text-white">
                        <i class="bi bi-download me-1"></i> Download PDF
                    </a>
                </div>
            @endif
        </div>
        <div class="card-body p-4">
            {{-- Kop Laporan --}}
            <div class="text-center mb-4 pb-3 border-bottom border-2">
                <h4 class="fw-bold mb-1 text-success-custom">BALAI PENYULUHAN PERTANIAN (BPP) KECAMATAN MANDIRANCAN</h4>
                <p class="mb-0 text-muted small">Alamat: Jl. Raya Mandirancan No.12, Kec. Mandirancan, Kabupaten Kuningan, Jawa Barat</p>
                <h5 class="fw-bold mt-3 text-dark">LAPORAN REKOMENDASI PEMILIHAN PESTISIDA PADA TANAMAN PADI</h5>
                <p class="mb-0 text-muted small">
                    Metode: AHP - TOPSIS | 
                    Varietas: <strong>{{ $selectedVarietas->nama_varietas ?? 'Semua Varietas' }}</strong> | 
                    Sasaran OPT: <strong>{{ $selectedOpt->nama_opt ?? '-' }}</strong>
                </p>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="150" class="text-muted">Tanggal Cetak</td>
                            <td width="10">:</td>
                            <td class="fw-bold">{{ now()->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Dibuat Oleh</td>
                            <td width="10">:</td>
                            <td class="fw-bold">Administrator SPK Pestisida</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6 text-md-end">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td class="text-muted">Jumlah Alternatif Sesuai</td>
                            <td width="10">:</td>
                            <td class="fw-bold">{{ count($ranking) }} Pestisida</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="7%">Ranking</th>
                            <th width="8%">Kode</th>
                            <th class="text-start">Nama Pestisida</th>
                            <th>Bahan Aktif</th>
                            <th>Produsen</th>
                            <th>Dosis Rekomendasi</th>
                            <th width="14%">Harga & Kemasan</th>
                            <th width="14%">Nilai Preferensi (C)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ranking as $index => $item)
                            <tr class="{{ $index == 0 ? 'table-success fw-bold' : '' }}">
                                <td class="fw-bold text-center">
                                    @if($index == 0) 🥇 1
                                    @elseif($index == 1) 🥈 2
                                    @elseif($index == 2) 🥉 3
                                    @else {{ $index + 1 }}
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $item['kode'] }}</td>
                                <td class="text-start"><strong>{{ $item['nama'] }}</strong></td>
                                <td class="small">{{ $item['bahan_aktif'] ?? '-' }}</td>
                                <td>{{ $item['produsen'] ?? 'N/A' }}</td>
                                <td>{{ $item['dosis'] ?? 'N/A' }} {{ $item['satuan'] ?? '' }}</td>
                                <td>
                                    @if(!empty($item['harga']))
                                        <strong>Rp{{ number_format($item['harga'], 0, ',', '.') }}</strong>
                                        @if(!empty($item['ukuran_kemasan']) && !empty($item['satuan_kemasan']))
                                            <br><small class="text-muted">{{ $item['ukuran_kemasan'] }} {{ $item['satuan_kemasan'] }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $index == 0 ? 'bg-success' : 'bg-secondary' }} px-3 py-2">
                                        {{ number_format($item['nilai'], 4) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada data alternatif untuk sasaran OPT terpilih.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(count($ranking) > 0)
                <div class="card bg-success-subtle border-0 rounded-3 p-4 mt-4 text-success-emphasis">
                    <div class="d-flex align-items-center gap-3">
                        <div class="fs-1">💡</div>
                        <div>
                            <h6 class="fw-bold mb-1">Rekomendasi Utama:</h6>
                            <p class="mb-0">Pestisida terbaik berdasarkan penilaian kriteria adalah <strong>{{ $ranking[0]['nama'] }}</strong> ({{ $ranking[0]['kode'] }}) dengan nilai preferensi tertinggi sebesar <strong>{{ number_format($ranking[0]['nilai'], 4) }}</strong>.</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Signature Block for Print --}}
            <div class="row mt-5 pt-4 d-none d-print-block">
                <div class="col-6"></div>
                <div class="col-6 text-center">
                    <p class="mb-5">Kuningan, {{ now()->format('d F Y') }}<br>Mengetahui,<br>Kepala BPP Kecamatan Mandirancan</p>
                    <div style="height: 60px;"></div>
                    <p class="fw-bold text-decoration-underline mb-0">___________________________</p>
                    <p class="text-muted small">NIP. .....................................</p>
                </div>
            </div>

        </div>
    </div>
    @else
        <div class="card border-0 shadow-sm p-5 text-center">
            <div class="fs-1 text-muted mb-3"><i class="bi bi-info-circle"></i></div>
            <h5 class="fw-bold">Silakan Pilih Sasaran OPT Terlebih Dahulu</h5>
            <p class="text-muted mb-0">Pilih salah satu sasaran OPT pada filter di atas untuk menampilkan laporan rekomendasi.</p>
        </div>
    @endif

</div>

@endsection