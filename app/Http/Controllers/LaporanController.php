<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\NilaiAlternatif;
use App\Services\TopsisService;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Controller untuk mengelola laporan hasil rekomendasi pestisida.
 * Menyediakan fitur ekspor laporan ke PDF.
 */
class LaporanController extends Controller
{
    protected TopsisService $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    /**
     * Menampilkan halaman laporan rekomendasi pestisida berdasarkan sasaran hama,
     * dan mendukung unduh laporan dalam format PDF.
     */
    public function rekomendasi(Request $request)
    {
        // 1. Ambil daftar sasaran hama unik untuk dropdown filter
        $sasarans = Alternatif::pluck('sasaran_hama_penyakit')
            ->flatMap(function ($item) {
                return array_map('trim', explode(',', $item));
            })
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $selectedSasaran = $request->input('sasaran');
        $ranking = [];

        // 2. Jika sasaran dipilih, lakukan kalkulasi TOPSIS
        if ($selectedSasaran) {
            $alternatif = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $selectedSasaran . '%')
                ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
                ->get();
            $kriteria = Kriteria::all();

            if (!$alternatif->isEmpty()) {
                // Ambil bobot kriteria admin
                $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

                // Bangun matriks keputusan dari nilai performa alternatif
                $matrixInput = [];
                foreach ($alternatif as $alt) {
                    foreach ($kriteria as $krit) {
                        $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                            ->where('kriteria_id', $krit->id)
                            ->value('nilai');
                        $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
                    }
                }

                // Jalankan kalkulasi perangkingan TOPSIS
                $topsisResult = $this->topsisService->hitung(
                    $alternatif,
                    $kriteria,
                    $matrixInput,
                    $bobotKriterias
                );

                $ranking = $topsisResult['rankings'];
            }
        }

        // 3. Jika ada parameter 'download', generate dan unduh file PDF
        if ($request->has('download') && $selectedSasaran && count($ranking) > 0) {
            $pdf = Pdf::loadView('laporan.pdf', [
                'ranking' => $ranking,
                'selectedSasaran' => $selectedSasaran,
                'date' => date('d-m-Y H:i')
            ]);
            return $pdf->download('laporan-rekomendasi-' . str_replace(' ', '-', strtolower($selectedSasaran)) . '.pdf');
        }

        return view(
            'laporan.rekomendasi',
            compact('ranking', 'sasarans', 'selectedSasaran')
        );
    }
}