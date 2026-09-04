<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Services\RecommendationService;
use App\Services\TopsisService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Controller untuk mengelola rekomendasi objektif (menggunakan bobot pakar/admin)
 * bagi Petani (view ringkas informatif) dan Admin (view detail matriks TOPSIS).
 */
class RekomendasiObjektifController extends Controller
{
    protected RecommendationService $recommendationService;
    protected TopsisService $topsisService;

    public function __construct(RecommendationService $recommendationService, TopsisService $topsisService)
    {
        $this->recommendationService = $recommendationService;
        $this->topsisService = $topsisService;
    }

    /**
     * Halaman Utama Rekomendasi Objektif (Petani)
     * Menampilkan hasil perangkingan pestisida terbaik berdasarkan varietas dan OPT yang dipilih.
     */
    public function index(Request $request)
    {
        $varietasId = $request->input('varietas_id', session('selected_varietas_id'));
        $optId = $request->input('opt_id', session('selected_opt_id'));
        $budgetMax = $request->has('budget_max') ? ($request->input('budget_max') ? (int) $request->input('budget_max') : null) : session('selected_budget_max');
        $budgetMin = $request->has('budget_min') ? ($request->input('budget_min') ? (int) $request->input('budget_min') : null) : session('selected_budget_min');

        // Proteksi: Petani wajib memilih varietas dan OPT terlebih dahulu
        if (!$varietasId || !$optId) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih varietas padi dan sasaran hama/penyakit (OPT) terlebih dahulu.');
        }

        session([
            'selected_varietas_id' => $varietasId,
            'selected_opt_id' => $optId
        ]);

        if ($budgetMax !== null) {
            session(['selected_budget_max' => $budgetMax]);
        }
        if ($budgetMin !== null) {
            session(['selected_budget_min' => $budgetMin]);
        }

        $result = $this->recommendationService->getObjectiveRecommendationWithBudget(
            (int) $varietasId,
            (int) $optId,
            $budgetMin,
            $budgetMax
        );

        if ($result['status'] === 'error') {
            return redirect()
                ->route('dashboard')
                ->with('error', $result['message']);
        }

        $ranking = $result['rankings'] ?? [];
        $varietas = $result['varietas'] ?? null;
        $opt = $result['opt'] ?? null;
        $kriterias = $result['kriterias'] ?? Kriteria::all();
        $totalTanpaFilter = $result['total_tanpa_filter'] ?? count($ranking);
        $warning = in_array($result['status'], ['empty', 'no_budget_match']) ? $result['message'] : null;

        return view(
            'rekomendasi-objektif.index',
            compact('ranking', 'varietas', 'opt', 'kriterias', 'budgetMin', 'budgetMax', 'totalTanpaFilter', 'warning')
        );
    }

    /**
     * Halaman Perhitungan Rekomendasi Objektif (Admin Panel)
     * Menampilkan hasil perankingan lengkap dengan rincian langkah perhitungan matriks TOPSIS.
     */
    public function admin(Request $request)
    {
        $varietasPadis = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        $selectedVarietasId = $request->input('varietas_id');
        $selectedOptId = $request->input('opt_id');

        $ranking = [];
        $alternatif = collect();
        $kriteria = Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $matrixX = [];
        $matrixR = [];
        $matrixV = [];
        $idealPositive = [];
        $idealNegative = [];
        $distances = [];
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();
        $selectedVarietas = null;
        $selectedOpt = null;

        if ($selectedOptId) {
            $selectedOpt = Opt::find($selectedOptId);
            if ($selectedVarietasId) {
                $selectedVarietas = VarietasPadi::find($selectedVarietasId);
            }

            $result = $this->recommendationService->getObjectiveRecommendation(
                (int) ($selectedVarietasId ?: 1),
                (int) $selectedOptId
            );

            if ($result['status'] === 'success') {
                $ranking = $result['rankings'];
                $alternatif = $result['alternatifs'];
                $matrixX = $result['matrix_x'];
                $matrixR = $result['matrix_r'];
                $matrixV = $result['matrix_v'];
                $idealPositive = $result['ideal_positive'];
                $idealNegative = $result['ideal_negative'];
                $distances = $result['distances'];
            }
        }

        return view(
            'rekomendasi-objektif.admin',
            compact(
                'ranking',
                'varietasPadis',
                'opts',
                'selectedVarietasId',
                'selectedOptId',
                'selectedVarietas',
                'selectedOpt',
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

    /**
     * Mengunduh laporan hasil rekomendasi objektif dalam format PDF.
     * Dapat diakses tanpa login — parameter varietas_id, opt_id, dan budget dikirim via query string atau session.
     */
    public function downloadPdf(Request $request)
    {
        $varietasId = $request->input('varietas_id', session('selected_varietas_id'));
        $optId      = $request->input('opt_id', session('selected_opt_id'));
        $budgetMax  = $request->has('budget_max') ? ($request->input('budget_max') ? (int) $request->input('budget_max') : null) : session('selected_budget_max');
        $budgetMin  = $request->has('budget_min') ? ($request->input('budget_min') ? (int) $request->input('budget_min') : null) : session('selected_budget_min');

        if (!$varietasId || !$optId) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih varietas padi dan sasaran hama/penyakit (OPT) terlebih dahulu.');
        }

        $result = $this->recommendationService->getObjectiveRecommendationWithBudget(
            (int) $varietasId,
            (int) $optId,
            $budgetMin,
            $budgetMax
        );

        if ($result['status'] === 'error') {
            return redirect()
                ->route('dashboard')
                ->with('error', $result['message']);
        }

        $ranking          = $result['rankings'] ?? [];
        $selectedVarietas = $result['varietas'] ?? null;
        $selectedOpt      = $result['opt'] ?? null;

        if (empty($ranking)) {
            return redirect()
                ->route('rekomendasi.objektif', ['varietas_id' => $varietasId, 'opt_id' => $optId])
                ->with('error', 'Tidak ada data untuk dicetak. Pastikan sudah ada hasil rekomendasi.');
        }

        $pdf = Pdf::loadView('laporan.pdf', [
            'ranking'          => $ranking,
            'selectedVarietas' => $selectedVarietas,
            'selectedOpt'      => $selectedOpt,
            'budgetMin'        => $budgetMin,
            'budgetMax'        => $budgetMax,
            'date'             => date('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        $optSlug  = Str::slug($selectedOpt->nama_opt ?? 'opt');
        $filename = 'laporan-objektif-' . $optSlug . '-' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}