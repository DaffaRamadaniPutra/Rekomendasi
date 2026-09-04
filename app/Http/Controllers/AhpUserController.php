<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Services\AhpService;

/**
 * Controller untuk mengelola kuesioner perbandingan kriteria AHP dari sisi Petani (User).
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
    public function index(Request $request)
    {
        $varietasId = $request->input('varietas_id', session('selected_varietas_id'));
        $optId = $request->input('opt_id', session('selected_opt_id'));

        // Mencegah petani langsung masuk tanpa memilih varietas & OPT terlebih dahulu
        if (!$varietasId || !$optId) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih varietas padi dan sasaran hama/penyakit (OPT) terlebih dahulu.');
        }

        session([
            'selected_varietas_id' => $varietasId,
            'selected_opt_id' => $optId
        ]);

        $selectedVarietas = VarietasPadi::find($varietasId);
        $selectedOpt = Opt::find($optId);
        $kriteria = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        return view(
            'ahp-user.index',
            compact('kriteria', 'selectedVarietas', 'selectedOpt')
        );
    }

    /**
     * Memproses kalkulasi kuesioner AHP petani, dan menyimpan bobot prioritas subjektif ke session.
     */
    public function hitung(Request $request)
    {
        $kriteria = Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $kriteriaIds = $kriteria->pluck('id')->toArray();

        $comparisonsInput = $request->input('nilai', []);

        // Hitung AHP (Bobot, CI, CR) menggunakan AhpService
        $result = $this->ahpService->hitung($kriteriaIds, $comparisonsInput);

        // Menyimpan hasil perhitungan ke dalam session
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

        return redirect()->route('rekomendasi.subjektif');
    }
}