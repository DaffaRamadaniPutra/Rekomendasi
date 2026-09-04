<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Rekomendasi Pemilihan Pestisida</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #2e7d32;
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
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        .data-table th {
            background-color: #2e7d32;
            color: white;
            font-weight: bold;
        }
        .data-table tr.top-rank {
            background-color: #e8f5e9;
            font-weight: bold;
        }
        .recommendation-box {
            background-color: #e8f5e9;
            border-left: 5px solid #2e7d32;
            padding: 12px;
            margin-bottom: 30px;
        }
        .recommendation-box h4 {
            margin: 0 0 5px 0;
            color: #2e7d32;
        }
        .recommendation-box p {
            margin: 0;
        }
        .signature-table {
            width: 100%;
            margin-top: 50px;
        }
        .signature-title {
            margin-bottom: 60px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Balai Penyuluhan Pertanian (BPP) Kecamatan Mandirancan</h2>
        <p>Alamat: Jl. Raya Mandirancan No.12, Kec. Mandirancan, Kabupaten Kuningan, Jawa Barat</p>
    </div>

    <div class="title">
        <h3>Laporan Hasil Rekomendasi Pemilihan Pestisida</h3>
        <p>Sistem Pendukung Keputusan (SPK) Rekomendasi Pemilihan Pestisida pada Tanaman Padi</p>
    </div>

    <table class="meta-table">
        <tr>
            <td width="20%"><strong>Varietas Padi:</strong></td>
            <td width="30%">{{ $selectedVarietas->nama_varietas ?? 'Semua Varietas' }}</td>
            <td width="20%"><strong>Tanggal Cetak:</strong></td>
            <td width="30%">{{ $date }}</td>
        </tr>
        <tr>
            <td><strong>Sasaran OPT:</strong></td>
            <td>{{ $selectedOpt->nama_opt ?? '-' }} ({{ $selectedOpt->jenis_opt ?? '-' }})</td>
            <td><strong>Metode Analisis:</strong></td>
            <td>AHP - TOPSIS (Objektif)</td>
        </tr>
        <tr>
            <td><strong>Penerima Laporan:</strong></td>
            <td>Kelompok Tani / Petani Padi</td>
            @if(!empty($budgetMax))
                <td><strong>Batas Anggaran:</strong></td>
                <td>Maks. Rp{{ number_format($budgetMax, 0, ',', '.') }}</td>
            @else
                <td></td>
                <td></td>
            @endif
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="7%">Ranking</th>
                <th width="8%">Kode</th>
                <th style="text-align: left;">Nama Pestisida</th>
                <th>Bahan Aktif</th>
                <th>Produsen</th>
                <th>Dosis</th>
                <th width="14%">Harga & Kemasan</th>
                <th width="14%">Nilai Preferensi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ranking as $index => $item)
                <tr class="{{ $index == 0 ? 'top-rank' : '' }}">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['kode'] }}</td>
                    <td style="text-align: left;">{{ $item['nama'] }}</td>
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
                    <td>{{ number_format($item['nilai'], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(count($ranking) > 0)
        <div class="recommendation-box">
            <h4>Rekomendasi Utama:</h4>
            <p>Berdasarkan perhitungan SPK dengan metode AHP-TOPSIS, alternatif pestisida terbaik untuk varietas <strong>{{ $selectedVarietas->nama_varietas ?? 'Padi' }}</strong> dengan sasaran <strong>{{ $selectedOpt->nama_opt ?? 'OPT' }}</strong> adalah <strong>{{ $ranking[0]['nama'] }}</strong> ({{ $ranking[0]['kode'] }}) dengan nilai preferensi tertinggi sebesar <strong>{{ number_format($ranking[0]['nilai'], 4) }}</strong>.</p>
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
                <div style="margin-top: 40px; font-weight: bold; text-decoration: underline;">
                    ___________________________
                </div>
                <div style="font-size: 10px; color: #555; margin-top: 5px;">
                    NIP. .....................................
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
