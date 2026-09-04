<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Services\RecommendationService;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Controller untuk mengelola laporan hasil rekomendasi pestisida.
 * Menyediakan fitur ekspor laporan ke PDF.
 */
class LaporanController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Menampilkan halaman laporan rekomendasi pestisida berdasarkan varietas & OPT,
     * dan mendukung unduh laporan dalam format PDF.
     */
    public function rekomendasi(Request $request)
    {
        $varietasList = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $opts = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        $selectedVarietasId = $request->input('varietas_id');
        $selectedOptId = $request->input('opt_id');
        $budgetMax = $request->input('budget_max') ? (int) $request->input('budget_max') : null;
        $budgetMin = $request->input('budget_min') ? (int) $request->input('budget_min') : null;

        $ranking = [];
        $selectedVarietas = null;
        $selectedOpt = null;

        if ($selectedOptId) {
            $selectedOpt = Opt::find($selectedOptId);
            if ($selectedVarietasId) {
                $selectedVarietas = VarietasPadi::find($selectedVarietasId);
            }

            $result = $this->recommendationService->getObjectiveRecommendationWithBudget(
                (int) ($selectedVarietasId ?: 1),
                (int) $selectedOptId,
                $budgetMin,
                $budgetMax
            );

            if ($result['status'] === 'success') {
                $ranking = $result['rankings'];
            }
        }

        // Jika ada parameter 'download', generate dan unduh file PDF
        if ($request->has('download') && $selectedOpt && count($ranking) > 0) {
            $pdf = Pdf::loadView('laporan.pdf', [
                'ranking' => $ranking,
                'selectedVarietas' => $selectedVarietas,
                'selectedOpt' => $selectedOpt,
                'budgetMin' => $budgetMin,
                'budgetMax' => $budgetMax,
                'date' => date('d-m-Y H:i')
            ])->setPaper('a4', 'landscape');

            $filename = 'laporan-rekomendasi-' . str_replace(' ', '-', strtolower($selectedOpt->nama_opt)) . '.pdf';
            return $pdf->download($filename);
        }

        return view(
            'laporan.rekomendasi',
            compact(
                'ranking',
                'varietasList',
                'opts',
                'selectedVarietasId',
                'selectedOptId',
                'selectedVarietas',
                'selectedOpt',
                'budgetMin',
                'budgetMax'
            )
        );
    }
}