<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Support\Str;
use App\Models\Kriteria;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Services\RecommendationService;
use App\Services\TopsisService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Controller untuk mengelola hasil rekomendasi subjektif bagi Petani (User)
 * berdasarkan preferensi bobot kriteria yang dimasukkan oleh petani tersebut.
 */
class RekomendasiSubjektifController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Menghitung dan menampilkan hasil analisis TOPSIS subjektif petani.
     */
    public function index(Request $request)
    {
        $varietasId = $request->input('varietas_id', session('selected_varietas_id'));
        $optId = $request->input('opt_id', session('selected_opt_id'));
        $bobotUser = session('bobot_user');
        $ahpUserDetails = session('ahp_user_details');
        $budgetMax = $request->has('budget_max') ? ($request->input('budget_max') ? (int) $request->input('budget_max') : null) : session('selected_budget_max');
        $budgetMin = $request->has('budget_min') ? ($request->input('budget_min') ? (int) $request->input('budget_min') : null) : session('selected_budget_min');

        // Mencegah akses langsung jika belum memilih varietas dan OPT
        if (!$varietasId || !$optId) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih varietas padi dan sasaran hama/penyakit (OPT) terlebih dahulu.');
        }

        // Proteksi: paksa petani mengisi perbandingan kriteria AHP dulu
        if (!$bobotUser) {
            return redirect()
                ->route('ahp.user')
                ->with('error', 'Silakan isi perbandingan kriteria AHP terlebih dahulu.');
        }

        $result = $this->recommendationService->getSubjectiveRecommendation(
            (int) $varietasId,
            (int) $optId,
            $bobotUser,
            $ahpUserDetails,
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
        $alternatif = $result['alternatifs'] ?? collect();
        $kriteria = $result['kriterias'] ?? collect();
        $matrixX = $result['matrix_x'] ?? [];
        $matrixR = $result['matrix_r'] ?? [];
        $matrixV = $result['matrix_v'] ?? [];
        $idealPositive = $result['ideal_positive'] ?? [];
        $idealNegative = $result['ideal_negative'] ?? [];
        $distances = $result['distances'] ?? [];
        $totalTanpaFilter = $result['total_tanpa_filter'] ?? count($ranking);
        $warning = in_array($result['status'], ['empty', 'no_budget_match']) ? $result['message'] : null;

        return view(
            'rekomendasi-subjektif.hasil',
            compact(
                'ranking',
                'varietas',
                'opt',
                'alternatif',
                'kriteria',
                'matrixX',
                'matrixR',
                'matrixV',
                'idealPositive',
                'idealNegative',
                'distances',
                'bobotUser',
                'ahpUserDetails',
                'budgetMin',
                'budgetMax',
                'totalTanpaFilter',
                'warning'
            )
        );
    }

    /**
     * Mengunduh laporan hasil rekomendasi subjektif dalam format PDF.
     * Dapat diakses tanpa login — data diambil dari session aktif petani.
     */
    public function downloadPdf(Request $request)
    {
        $varietasId    = $request->input('varietas_id', session('selected_varietas_id'));
        $optId         = $request->input('opt_id', session('selected_opt_id'));
        $bobotUser     = session('bobot_user');
        $ahpUserDetails = session('ahp_user_details');
        $budgetMax     = $request->has('budget_max') ? ($request->input('budget_max') ? (int) $request->input('budget_max') : null) : session('selected_budget_max');
        $budgetMin     = $request->has('budget_min') ? ($request->input('budget_min') ? (int) $request->input('budget_min') : null) : session('selected_budget_min');

        // Pastikan data sesi tersedia; arahkan jika tidak lengkap
        if (!$varietasId || !$optId) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Silakan pilih varietas padi dan sasaran hama/penyakit (OPT) terlebih dahulu.');
        }

        if (!$bobotUser) {
            return redirect()
                ->route('ahp.user')
                ->with('error', 'Silakan isi perbandingan kriteria AHP terlebih dahulu.');
        }

        $result = $this->recommendationService->getSubjectiveRecommendation(
            (int) $varietasId,
            (int) $optId,
            $bobotUser,
            $ahpUserDetails,
            $budgetMin,
            $budgetMax
        );

        if ($result['status'] === 'error') {
            return redirect()
                ->route('dashboard')
                ->with('error', $result['message']);
        }

        $ranking  = $result['rankings'] ?? [];
        $varietas = $result['varietas'] ?? null;
        $opt      = $result['opt'] ?? null;
        $kriteria = $result['kriterias'] ?? collect();

        if (empty($ranking)) {
            return redirect()
                ->route('rekomendasi.subjektif.hasil')
                ->with('error', 'Tidak ada data untuk dicetak. Pastikan sudah ada hasil rekomendasi.');
        }

        $pdf = Pdf::loadView('laporan.pdf-subjektif', [
            'ranking'        => $ranking,
            'varietas'       => $varietas,
            'opt'            => $opt,
            'kriteria'       => $kriteria,
            'bobotUser'      => $bobotUser,
            'ahpUserDetails' => $ahpUserDetails,
            'budgetMin'      => $budgetMin,
            'budgetMax'      => $budgetMax,
            'date'           => date('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        $optSlug  = Str::slug($opt->nama_opt ?? 'opt');
        $filename = 'laporan-subjektif-' . $optSlug . '-' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}