<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\VarietasOpt;
use App\Services\RecommendationService;

/**
 * Controller untuk halaman utama (landing page) bagi Petani/User.
 * Mengelola seleksi bertingkat: Varietas Padi -> Hama/Penyakit (OPT) -> Rekomendasi Pestisida.
 */
class DashboardController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Menampilkan halaman dashboard utama beserta filter varietas padi dan sasaran OPT.
     */
    public function index(Request $request)
    {
        $jumlahKriteria = Kriteria::count();
        $jumlahAlternatif = Alternatif::count();
        $jumlahVarietas = VarietasPadi::count();
        $jumlahOpt = Opt::count();

        // 1. Ambil seluruh data master varietas padi
        $varietasPadis = VarietasPadi::orderBy('nama_varietas', 'asc')->get();

        // 2. Baca input varietas, OPT, dan budget dari request atau session
        $selectedVarietasId = $request->input('varietas_id', session('selected_varietas_id'));
        $selectedOptId = $request->input('opt_id', session('selected_opt_id'));
        $selectedBudgetMax = $request->has('budget_max') ? ($request->input('budget_max') ? (int) $request->input('budget_max') : null) : session('selected_budget_max');
        $selectedBudgetMin = $request->has('budget_min') ? ($request->input('budget_min') ? (int) $request->input('budget_min') : null) : session('selected_budget_min');

        $selectedVarietas = null;
        $selectedOpt = null;
        $availableOpts = collect();
        $alternatifs = collect();
        $varietasOptInfo = null;

        if ($selectedVarietasId) {
            session(['selected_varietas_id' => $selectedVarietasId]);
            $selectedVarietas = VarietasPadi::find($selectedVarietasId);

            if ($selectedVarietas) {
                // Ambil daftar OPT yang relevan dengan varietas terpilih
                $availableOpts = $this->recommendationService->getAvailableOptByVarietas($selectedVarietasId);
            }
        } else {
            session()->forget('selected_varietas_id');
            session()->forget('selected_opt_id');
            session()->forget('selected_budget_max');
            session()->forget('selected_budget_min');
        }

        if ($selectedVarietasId && $selectedOptId) {
            session(['selected_opt_id' => $selectedOptId]);
            $selectedOpt = Opt::find($selectedOptId);

            if ($selectedOpt) {
                // Simpan atau bersihkan budget di session
                if ($selectedBudgetMax !== null) {
                    session(['selected_budget_max' => $selectedBudgetMax]);
                } else {
                    session()->forget('selected_budget_max');
                }
                if ($selectedBudgetMin !== null) {
                    session(['selected_budget_min' => $selectedBudgetMin]);
                } else {
                    session()->forget('selected_budget_min');
                }

                // Ambil info status ketahanan varietas terhadap OPT ini
                $varietasOptInfo = VarietasOpt::where('varietas_id', $selectedVarietasId)
                    ->where('opt_id', $selectedOptId)
                    ->first();

                // Ambil alternatif pestisida yang cocok dengan sasaran OPT (dengan filter budget jika aktif)
                $alternatifs = $this->recommendationService->getPesticidesByOptWithBudget(
                    $selectedOptId,
                    $selectedBudgetMin,
                    $selectedBudgetMax
                );
            }
        } else {
            session()->forget('selected_opt_id');
        }

        return view(
            'dashboard.index',
            compact(
                'jumlahKriteria',
                'jumlahAlternatif',
                'jumlahVarietas',
                'jumlahOpt',
                'varietasPadis',
                'selectedVarietasId',
                'selectedVarietas',
                'availableOpts',
                'selectedOptId',
                'selectedOpt',
                'selectedBudgetMax',
                'selectedBudgetMin',
                'varietasOptInfo',
                'alternatifs'
            )
        );
    }

    /**
     * Endpoint API JSON untuk mengambil daftar OPT berdasarkan varietas_id secara dinamis (AJAX).
     */
    public function getOptByVarietas(int $varietasId)
    {
        $opts = $this->recommendationService->getAvailableOptByVarietas($varietasId);

        return response()->json([
            'status' => 'success',
            'data' => $opts->map(function ($opt) {
                return [
                    'id' => $opt->id,
                    'kode_opt' => $opt->kode_opt,
                    'nama_opt' => $opt->nama_opt,
                    'jenis_opt' => $opt->jenis_opt,
                    'status' => $opt->pivot->status ?? 'dapat terserang',
                    'keterangan' => $opt->pivot->keterangan ?? null
                ];
            })
        ]);
    }

    /**
     * Menghapus seluruh filter seleksi dari session dan mengalihkan kembali ke dashboard.
     */
    public function resetFilter()
    {
        session()->forget([
            'selected_varietas_id',
            'selected_opt_id',
            'selected_budget_max',
            'selected_budget_min',
            'selected_sasaran',
            'bobot_user',
            'ahp_user_details'
        ]);
        return redirect()->route('dashboard');
    }

    /**
     * Menampilkan halaman informasi cara penggunaan sistem.
     */
    public function informasi()
    {
        return view('dashboard.informasi');
    }

    /**
     * Menampilkan halaman tentang sistem SPK Pestisida.
     */
    public function tentang()
    {
        return view('dashboard.tentang');
    }
}