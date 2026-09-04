<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Rekomendasi Subjektif Pestisida</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #b45309;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #b45309;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 10px;
            color: #666;
        }
        .title {
            text-align: center;
            margin-bottom: 20px;
        }
        .title h3 {
            margin: 0 0 5px 0;
            font-size: 14px;
            text-decoration: underline;
        }
        .title p {
            margin: 0;
            font-size: 11px;
            color: #444;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .meta-table td {
            padding: 3px 0;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #b45309;
            border-bottom: 1px solid #b45309;
            padding-bottom: 4px;
            margin-bottom: 10px;
            margin-top: 20px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: center;
        }
        .data-table th {
            background-color: #b45309;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        .data-table tr.top-rank {
            background-color: #fef3c7;
            font-weight: bold;
        }
        .ahp-badge-konsisten {
            color: #166534;
            font-weight: bold;
        }
        .ahp-badge-tidak {
            color: #991b1b;
            font-weight: bold;
        }
        .cr-box {
            background-color: #fffbeb;
            border: 1px solid #fcd34d;
            padding: 8px 12px;
            margin-bottom: 14px;
            font-size: 11px;
        }
        .recommendation-box {
            background-color: #fef3c7;
            border-left: 5px solid #b45309;
            padding: 12px;
            margin-bottom: 20px;
        }
        .recommendation-box h4 {
            margin: 0 0 5px 0;
            color: #b45309;
        }
        .recommendation-box p {
            margin: 0;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
        }
        .signature-title {
            margin-bottom: 60px;
        }
        .footer-note {
            font-size: 10px;
            color: #888;
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid #eee;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Balai Penyuluhan Pertanian (BPP) Kecamatan Mandirancan</h2>
        <p>Alamat: Jl. Raya Mandirancan No.12, Kec. Mandirancan, Kabupaten Kuningan, Jawa Barat</p>
    </div>

    <div class="title">
        <h3>Laporan Hasil Rekomendasi Pestisida (Subjektif &mdash; Petani Mandiri)</h3>
        <p>Sistem Pendukung Keputusan (SPK) Rekomendasi Pemilihan Pestisida pada Tanaman Padi</p>
    </div>

    <table class="meta-table">
        <tr>
            <td width="20%"><strong>Varietas Padi:</strong></td>
            <td width="30%">{{ $varietas->nama_varietas ?? 'Semua Varietas' }}</td>
            <td width="20%"><strong>Tanggal Cetak:</strong></td>
            <td width="30%">{{ $date }}</td>
        </tr>
        <tr>
            <td><strong>Sasaran OPT:</strong></td>
            <td>{{ $opt->nama_opt ?? '-' }} ({{ $opt->jenis_opt ?? '-' }})</td>
            <td><strong>Metode Analisis:</strong></td>
            <td>AHP - TOPSIS (Subjektif Petani)</td>
        </tr>
        <tr>
            <td><strong>Konsistensi AHP:</strong></td>
            <td>
                CR = {{ number_format($ahpUserDetails['cr'] ?? 0, 4) }}
                @if($ahpUserDetails['is_consistent'] ?? false)
                    <span class="ahp-badge-konsisten">(Konsisten &#10003;)</span>
                @else
                    <span class="ahp-badge-tidak">(Tidak Konsisten &#10007;)</span>
                @endif
            </td>
            <td><strong>Penerima Laporan:</strong></td>
            <td>Petani Padi Mandiri</td>
        </tr>
        @if(!empty($budgetMax))
        <tr>
            <td><strong>Batas Anggaran:</strong></td>
            <td colspan="3">Maks. Rp{{ number_format($budgetMax, 0, ',', '.') }}</td>
        </tr>
        @endif
    </table>

    {{-- Bobot Kriteria AHP User --}}
    @if(isset($bobotUser) && count($bobotUser) > 0)
    <div class="section-title">Bobot Prioritas Kriteria (Hasil AHP Petani)</div>
    <div class="cr-box">
        Consistency Index (CI): <strong>{{ number_format($ahpUserDetails['ci'] ?? 0, 4) }}</strong>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Consistency Ratio (CR): <strong>{{ number_format($ahpUserDetails['cr'] ?? 0, 4) }}</strong>
        &nbsp;&nbsp;|&nbsp;&nbsp;
        Status:
        @if($ahpUserDetails['is_consistent'] ?? false)
            <span class="ahp-badge-konsisten">Konsisten (CR &lt; 0.1)</span>
        @else
            <span class="ahp-badge-tidak">Tidak Konsisten (CR &ge; 0.1) &mdash; gunakan hasil dengan hati-hati</span>
        @endif
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">Kode</th>
                <th style="text-align:left;">Nama Kriteria</th>
                <th width="12%">Atribut</th>
                <th width="22%">Bobot Prioritas (W)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bobotUser as $kId => $w)
                @php $krit = $kriteria->firstWhere('id', $kId); @endphp
                @if($krit)
                <tr>
                    <td>{{ $krit->kode_kriteria }}</td>
                    <td style="text-align:left;">{{ $krit->nama_kriteria }}</td>
                    <td>{{ ucfirst($krit->atribut) }}</td>
                    <td><strong>{{ number_format($w, 4) }}</strong></td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- Tabel Perangkingan --}}
    <div class="section-title">Hasil Perangkingan Alternatif Pestisida (TOPSIS)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="7%">Ranking</th>
                <th width="8%">Kode</th>
                <th style="text-align:left;">Nama Pestisida</th>
                <th>Bahan Aktif</th>
                <th>Produsen</th>
                <th>Dosis</th>
                <th width="14%">Harga &amp; Kemasan</th>
                <th width="13%">Nilai Preferensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ranking as $index => $item)
                <tr class="{{ $index == 0 ? 'top-rank' : '' }}">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td style="text-align:left;">{{ $item['nama'] }}</td>
                    <td style="font-size: 10px;">{{ $item['bahan_aktif'] ?? '-' }}</td>
                    <td>{{ $item['produsen'] ?? 'N/A' }}</td>
                    <td>{{ $item['dosis'] ?? 'N/A' }} {{ $item['satuan'] ?? '' }}</td>
                    <td style="font-size: 10px;">
                        @if(!empty($item['harga']))
                            <strong>Rp{{ number_format($item['harga'], 0, ',', '.') }}</strong>
                            @if(!empty($item['ukuran_kemasan']) && !empty($item['satuan_kemasan']))
                                <br>{{ $item['ukuran_kemasan'] }} {{ $item['satuan_kemasan'] }}
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ number_format($item['nilai'], 4) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($ranking) > 0)
        <div class="recommendation-box">
            <h4>Rekomendasi Utama untuk Anda:</h4>
            <p>Berdasarkan bobot kriteria yang Anda tentukan sendiri melalui kuesioner AHP, pestisida terbaik untuk varietas <strong>{{ $varietas->nama_varietas ?? 'Padi' }}</strong> dengan sasaran <strong>{{ $opt->nama_opt ?? 'OPT' }}</strong> adalah <strong>{{ $ranking[0]['nama'] }}</strong> ({{ $ranking[0]['kode'] }}) dengan nilai preferensi subjektif tertinggi sebesar <strong>{{ number_format($ranking[0]['nilai'], 4) }}</strong>.</p>
            @if(!empty($ranking[0]['harga']))
            <p style="margin-top: 6px;">Estimasi harga: <strong>Rp{{ number_format($ranking[0]['harga'], 0, ',', '.') }}</strong>{{ !empty($ranking[0]['ukuran_kemasan']) ? ' / ' . $ranking[0]['ukuran_kemasan'] . ' ' . $ranking[0]['satuan_kemasan'] : '' }}.</p>
            @endif
        </div>
    @endif

    <table class="signature-table">
        <tr>
            <td width="60%"></td>
            <td width="40%" style="text-align: center;">
                <div class="signature-title">
                    Kuningan, {{ date('d F Y') }}<br>
                    Mengetahui,<br>
                    Kepala BPP Kecamatan Mandirancan
                </div>
                <div style="margin-top: 40px; font-weight: bold;">
                    ___________________________
                </div>
                <div style="font-size: 10px; color: #555; margin-top: 5px;">
                    NIP. .....................................
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dicetak dari Sistem Pendukung Keputusan Rekomendasi Pestisida &mdash; BPP Kecamatan Mandirancan &bull; {{ $date }}
    </div>

</body>
</html>
