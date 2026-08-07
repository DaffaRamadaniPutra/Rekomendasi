<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\PerbandinganKriteria;
use App\Services\AhpService;

/**
 * Controller untuk mengelola input matriks perbandingan kriteria AHP oleh Admin/Pakar.
 */
class AhpAdminController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    /**
     * Menampilkan halaman input perbandingan kriteria berpasangan untuk Admin.
     */
    public function index()
    {
        $kriteria = Kriteria::all();

        // Ambil data perbandingan yang tersimpan di database untuk ditampilkan kembali di form
        $comparisons = [];
        $saved = PerbandinganKriteria::all();
        foreach ($saved as $item) {
            $comparisons[$item->kriteria_1][$item->kriteria_2] = $item->nilai;
        }

        return view(
            'ahp-admin.index',
            compact('kriteria', 'comparisons')
        );
    }

    /**
     * Menyimpan perbandingan baru, menghitung bobot menggunakan AhpService,
     * dan memperbarui tabel bobot jika perbandingannya konsisten (CR < 0.1).
     */
    public function store(Request $request)
    {
        $kriteria = Kriteria::all();
        $kriteriaIds = $kriteria->pluck('id')->toArray();

        // 1. Bersihkan tabel perbandingan lama dan simpan perbandingan baru ke database
        PerbandinganKriteria::truncate();

        $comparisonsInput = $request->input('nilai', []);

        foreach ($kriteria as $i => $k1) {
            foreach ($kriteria as $j => $k2) {
                if ($i < $j) {
                    $nilai = isset($comparisonsInput[$k1->id][$k2->id]) ? (float) $comparisonsInput[$k1->id][$k2->id] : 1.0;
                    PerbandinganKriteria::create([
                        'kriteria_1' => $k1->id,
                        'kriteria_2' => $k2->id,
                        'nilai' => $nilai
                    ]);
                }
            }
        }

        // 2. Hitung AHP (Bobot, CI, CR) menggunakan AhpService
        $result = $this->ahpService->hitung($kriteriaIds, $comparisonsInput);

        // 3. Jika konsisten (CR < 0.1), simpan hasil bobot akhir ke tabel bobot_kriterias
        if ($result['is_consistent']) {
            BobotKriteria::truncate();
            foreach ($result['weights'] as $kId => $weight) {
                BobotKriteria::create([
                    'kriteria_id' => $kId,
                    'bobot' => $weight
                ]);
            }
            session()->flash('success', 'Perhitungan AHP berhasil. Matriks perbandingan konsisten dan bobot kriteria telah disimpan.');
        } else {
            session()->flash('error', 'Peringatan: Matriks perbandingan TIDAK KONSISTEN (CR = ' . round($result['cr'], 4) . ' >= 0.1). Bobot kriteria tidak diperbarui di database. Silakan sesuaikan kembali perbandingan Anda.');
        }

        // Siapkan variabel hasil kalkulasi untuk ditampilkan ke halaman view hasil
        $matriks = $result['matrix'];
        $normalisasi = $result['normalized_matrix'];
        $bobot = $result['weights_raw'];
        $colSums = $result['col_sums'];
        $ci = $result['ci'];
        $cr = $result['cr'];
        $isConsistent = $result['is_consistent'];

        return view(
            'ahp-admin.hasil',
            compact(
                'kriteria',
                'matriks',
                'normalisasi',
                'bobot',
                'colSums',
                'ci',
                'cr',
                'isConsistent'
            )
        );
    }
}