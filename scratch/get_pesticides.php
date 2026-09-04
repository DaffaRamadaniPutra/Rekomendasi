<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$kriterias = App\Models\Kriteria::orderBy('kode_kriteria')->get();
$alternatifs = App\Models\Alternatif::with(['nilaiAlternatifs.kriteria'])->orderBy('kode_alternatif')->get();

$data = [
    'kriteria' => $kriterias->map(function($k) {
        return [
            'id' => $k->id,
            'kode' => $k->kode_kriteria,
            'nama' => $k->nama_kriteria,
            'atribut' => $k->atribut,
        ];
    }),
    'total_pestisida' => $alternatifs->count(),
    'pestisida' => $alternatifs->map(function($a) {
        $scores = [];
        foreach ($a->nilaiAlternatifs as $na) {
            $scores[$na->kriteria->kode_kriteria ?? ('ID_'.$na->kriteria_id)] = [
                'nilai' => (float)$na->nilai,
                'keterangan' => $na->keterangan ?? ''
            ];
        }
        return [
            'id' => $a->id,
            'kode' => $a->kode_alternatif,
            'nama' => $a->nama_alternatif,
            'kategori' => $a->kategori ?? null,
            'harga' => $a->harga ?? null,
            'satuan' => $a->satuan ?? null,
            'nilai_kriteria' => $scores
        ];
    })
];

echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
