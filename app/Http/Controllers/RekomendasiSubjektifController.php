<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\NilaiAlternatif;
use App\Services\TopsisService;

/**
 * Controller untuk mengelola hasil rekomendasi subjektif bagi Petani (User)
 * berdasarkan preferensi bobot kriteria yang dimasukkan oleh petani tersebut.
 */
class RekomendasiSubjektifController extends Controller
{
    protected TopsisService $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    /**
     * Menghitung dan menampilkan hasil analisis TOPSIS subjektif petani.
     */
    public function index()
    {
        $selectedSasaran = session('selected_sasaran');

        // Mencegah akses langsung jika belum memilih sasaran hama
        if (!$selectedSasaran) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih sasaran hama atau penyakit terlebih dahulu.');
        }

        // Ambil data bobot kriteria subjektif hasil kalkulasi AHP petani dari session
        $bobotUser = session('bobot_user');
        $ahpUserDetails = session('ahp_user_details');

        // Proteksi: paksa petani mengisi perbandingan kriteria AHP dulu
        if (!$bobotUser) {
            return redirect()
                ->route('ahp.user')
                ->with(
                    'error',
                    'Silakan isi perbandingan kriteria terlebih dahulu.'
                );
        }

        $alternatif = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $selectedSasaran . '%')
            ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
            ->get();
        $kriteria = Kriteria::all();

        if ($alternatif->isEmpty()) {
            $ranking = [];
            return view(
                'rekomendasi-subjektif.hasil',
                compact('ranking', 'selectedSasaran')
            )->with('warning', 'Tidak ada alternatif pestisida yang sesuai dengan sasaran hama/penyakit terpilih.');
        }

        // 1. Mengambil matriks performa pestisida dari database (matriks keputusan X)
        $matrixInput = [];
        foreach ($alternatif as $alt) {
            foreach ($kriteria as $krit) {
                $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $krit->id)
                    ->value('nilai');
                $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
            }
        }

        // 2. Jalankan perhitungan TOPSIS menggunakan bobot kriteria subjektif ($bobotUser)
        $topsisResult = $this->topsisService->hitung(
            $alternatif,
            $kriteria,
            $matrixInput,
            $bobotUser
        );

        // Tarik variabel hasil perhitungan TOPSIS detail
        $ranking = $topsisResult['rankings'];
        $matrixX = $topsisResult['matrix_x'];
        $matrixR = $topsisResult['matrix_r'];
        $matrixV = $topsisResult['matrix_v'];
        $idealPositive = $topsisResult['ideal_positive'];
        $idealNegative = $topsisResult['ideal_negative'];
        $distances = $topsisResult['distances'];

        return view(
            'rekomendasi-subjektif.hasil',
            compact(
                'ranking',
                'selectedSasaran',
                'alternatif',
                'kriteria',
                'matrixX',
                'matrixR',
                'matrixV',
                'idealPositive',
                'idealNegative',
                'distances',
                'bobotUser',
                'ahpUserDetails'
            )
        );
    }
}