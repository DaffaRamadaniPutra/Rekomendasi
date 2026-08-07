<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\NilaiAlternatif;
use App\Services\TopsisService;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola rekomendasi objektif (menggunakan bobot pakar/admin)
 * bagi Petani (view ringkas) dan Admin (view detail langkah TOPSIS).
 */
class RekomendasiObjektifController extends Controller
{
    protected TopsisService $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    /**
     * Halaman Utama Rekomendasi Objektif (Petani)
     * Menampilkan hasil perangkingan pestisida secara sederhana tanpa rumus detail.
     */
    public function index()
    {
        $selectedSasaran = session('selected_sasaran');

        // Proteksi: Petani wajib memfilter hama terlebih dahulu
        if (!$selectedSasaran) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih sasaran hama atau penyakit terlebih dahulu.');
        }

        // Filter pestisida berdasarkan kecocokan hama/penyakit yang dipilih
        $alternatif = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $selectedSasaran . '%')
            ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
            ->get();
        $kriteria = Kriteria::all();

        if ($alternatif->isEmpty()) {
            $ranking = [];
            return view(
                'rekomendasi-objektif.index',
                compact('ranking', 'selectedSasaran')
            )->with('warning', 'Tidak ada alternatif pestisida yang sesuai dengan sasaran hama/penyakit terpilih.');
        }

        // 1. Mengambil bobot kriteria objektif (hasil perbandingan AHP admin)
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

        // Validasi: pastikan admin sudah menentukan bobot kriteria
        if (count($bobotKriterias) < $kriteria->count()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Bobot kriteria admin belum ditentukan. Silakan hubungi administrator.');
        }

        // 2. Membangun matriks keputusan dari nilai performa alternatif
        $matrixInput = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $krit) {
                $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $krit->id)
                    ->value('nilai');
                $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
            }
        }

        // 3. Jalankan kalkulasi perangkingan TOPSIS
        $topsisResult = $this->topsisService->hitung(
            $alternatif,
            $kriteria,
            $matrixInput,
            $bobotKriterias
        );

        $ranking = $topsisResult['rankings'];

        return view(
            'rekomendasi-objektif.index',
            compact('ranking', 'selectedSasaran')
        );
    }

    /**
     * Halaman Perhitungan Rekomendasi Objektif (Admin Panel)
     * Menampilkan hasil perankingan lengkap dengan rincian langkah perhitungan matriks TOPSIS.
     */
    public function admin(Request $request)
    {
        // 1. Ambil daftar sasaran hama unik dari database untuk pilihan dropdown filter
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
        $alternatif = collect();
        $kriteria = Kriteria::all();
        $matrixX = [];
        $matrixR = [];
        $matrixV = [];
        $idealPositive = [];
        $idealNegative = [];
        $distances = [];
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

        // 2. Jika sasaran hama dipilih, jalankan kalkulasi TOPSIS detail
        if ($selectedSasaran) {
            $alternatif = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $selectedSasaran . '%')
                ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
                ->get();

            if (!$alternatif->isEmpty() && count($bobotKriterias) >= $kriteria->count()) {
                $matrixInput = [];
                foreach ($alternatif as $alt) {
                    foreach ($kriteria as $krit) {
                        $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                            ->where('kriteria_id', $krit->id)
                            ->value('nilai');
                        $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
                    }
                }

                // Kalkulasi TOPSIS detail
                $topsisResult = $this->topsisService->hitung(
                    $alternatif,
                    $kriteria,
                    $matrixInput,
                    $bobotKriterias
                );

                // Tarik seluruh data matriks langkah TOPSIS
                $ranking = $topsisResult['rankings'];
                $matrixX = $topsisResult['matrix_x'];
                $matrixR = $topsisResult['matrix_r'];
                $matrixV = $topsisResult['matrix_v'];
                $idealPositive = $topsisResult['ideal_positive'];
                $idealNegative = $topsisResult['ideal_negative'];
                $distances = $topsisResult['distances'];
            }
        }

        return view(
            'rekomendasi-objektif.admin',
            compact(
                'ranking',
                'sasarans',
                'selectedSasaran',
                'alternatif',
                'kriteria',
                'matrixX',
                'matrixR',
                'matrixV',
                'idealPositive',
                'idealNegative',
                'distances',
                'bobotKriterias'
            )
        );
    }
}