<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\Alternatif;
use App\Models\NilaiAlternatif;
use App\Services\TopsisService;

/**
 * Controller untuk halaman perhitungan di panel admin.
 * Menampilkan ringkasan hasil bobot AHP dan hasil perangkingan TOPSIS.
 */
class PerhitunganController extends Controller
{
    protected TopsisService $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    /**
     * Menampilkan halaman ringkasan hasil perhitungan AHP (bobot prioritas kriteria).
     */
    public function ahp()
    {
        $kriteria = Kriteria::all();

        // Ambil bobot kriteria yang telah tersimpan beserta relasi kriterianya
        $bobot = BobotKriteria::with('kriteria')
            ->get();

        return view(
            'perhitungan.ahp',
            compact(
                'kriteria',
                'bobot'
            )
        );
    }

    /**
     * Menampilkan halaman ringkasan hasil perhitungan TOPSIS (perangkingan semua alternatif).
     */
    public function topsis()
    {
        $alternatif = Alternatif::orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')->get();
        $kriteria = Kriteria::all();

        // 1. Ambil bobot kriteria objektif admin dari database
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

        // 2. Bangun matriks keputusan dari tabel nilai alternatif
        $matrixInput = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $krit) {
                $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $krit->id)
                    ->value('nilai');
                $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
            }
        }

        // 3. Jalankan kalkulasi TOPSIS untuk menghasilkan perangkingan
        $topsisResult = $this->topsisService->hitung(
            $alternatif,
            $kriteria,
            $matrixInput,
            $bobotKriterias
        );

        $ranking = $topsisResult['rankings'];

        return view(
            'perhitungan.topsis',
            compact(
                'alternatif',
                'kriteria',
                'ranking',
                'bobotKriterias',
                'topsisResult'
            )
        );
    }
}