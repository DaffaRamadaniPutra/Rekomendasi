<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Services\AhpService;

/**
 * Controller untuk mengelola form perbandingan kriteria AHP dari sisi Petani (User).
 */
class AhpUserController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    /**
     * Menampilkan form kuesioner perbandingan kriteria AHP untuk petani.
     */
    public function index()
    {
        $kriteria = Kriteria::all();
        $selectedSasaran = session('selected_sasaran');

        // Mencegah petani langsung masuk tanpa memilih sasaran hama terlebih dahulu
        if (!$selectedSasaran) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih sasaran hama atau penyakit terlebih dahulu.');
        }

        return view(
            'ahp-user.index',
            compact('kriteria', 'selectedSasaran')
        );
    }

    /**
     * Memproses kalkulasi kuesioner AHP petani, dan menyimpan bobot prioritas subjektif ke session.
     */
    public function hitung(Request $request)
    {
        $kriteria = Kriteria::all();
        $kriteriaIds = $kriteria->pluck('id')->toArray();

        $comparisonsInput = $request->input('nilai', []);

        // Hitung AHP (Bobot, CI, CR) menggunakan AhpService
        $result = $this->ahpService->hitung($kriteriaIds, $comparisonsInput);

        // Menyimpan hasil perhitungan sementara ke dalam session (karena petani tidak perlu menyimpan permanen di DB)
        session([
            'bobot_user' => $result['weights'], // format: [kriteria_id => bobot]
            'ahp_user_details' => [
                'matrix' => $result['matrix'],
                'normalized_matrix' => $result['normalized_matrix'],
                'weights_raw' => $result['weights_raw'],
                'col_sums' => $result['col_sums'],
                'ci' => $result['ci'],
                'cr' => $result['cr'],
                'is_consistent' => $result['is_consistent']
            ]
        ]);

        // Berikan alert penanda status konsistensi
        if (!$result['is_consistent']) {
            session()->flash('warning', 'Pemberitahuan: Matriks perbandingan Anda tidak konsisten (CR >= 0.1). Disarankan untuk meninjau kembali tingkat kepentingan yang Anda masukkan.');
        } else {
            session()->flash('success', 'Bobot preferensi Anda berhasil dihitung secara konsisten.');
        }

        // Lanjut ke perhitungan TOPSIS subjektif
        return redirect()->route('rekomendasi.subjektif');
    }
}