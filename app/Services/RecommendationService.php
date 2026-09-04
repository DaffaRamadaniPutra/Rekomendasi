<?php

namespace App\Services;

use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\NilaiAlternatif;
use Illuminate\Support\Collection;

/**
 * Service untuk menangani logika alur rekomendasi bertingkat:
 * Varietas Padi -> Hama/Penyakit (OPT) -> Filter Pestisida -> Bobot AHP -> Perangkingan TOPSIS.
 */
class RecommendationService
{
    protected TopsisService $topsisService;
    protected AhpService $ahpService;

    public function __construct(TopsisService $topsisService, AhpService $ahpService)
    {
        $this->topsisService = $topsisService;
        $this->ahpService = $ahpService;
    }

    /**
     * Mengambil daftar OPT (Hama & Penyakit) yang berhubungan / menyerang varietas padi tertentu.
     *
     * @param int $varietasId
     * @return Collection
     */
    public function getAvailableOptByVarietas(int $varietasId): Collection
    {
        $varietas = VarietasPadi::with(['opts'])->find($varietasId);

        if (!$varietas) {
            return collect();
        }

        // Jika terdapat relasi di varietas_opt, ambil OPT terkait
        if ($varietas->opts->isNotEmpty()) {
            return $varietas->opts;
        }

        // Fallback: Jika varietas belum memiliki relasi khusus, kembalikan semua OPT yang ada
        return Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();
    }

    /**
     * Mengambil daftar alternatif pestisida yang sesuai dengan sasaran OPT.
     *
     * @param int $optId
     * @return Collection
     */
    public function getPesticidesByOpt(int $optId): Collection
    {
        $opt = Opt::find($optId);
        if (!$opt) {
            return collect();
        }

        // 1. Coba ambil melalui relasi pivot pestisida_opt
        $alternatifs = Alternatif::whereHas('opts', function ($query) use ($optId) {
            $query->where('opts.id', $optId);
        })
        ->with(['bahanAktifs', 'nilaiAlternatif.kriteria'])
        ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
        ->get();

        // 2. Fallback backward-compatible: Jika pivot belum terisi, cari berdasarkan teks sasaran_hama_penyakit
        if ($alternatifs->isEmpty()) {
            $alternatifs = Alternatif::where('sasaran_hama_penyakit', 'LIKE', '%' . $opt->nama_opt . '%')
                ->orWhere('sasaran_hama_penyakit', 'LIKE', '%' . explode(' ', $opt->nama_opt)[0] . '%')
                ->with(['bahanAktifs', 'nilaiAlternatif.kriteria'])
                ->orderByRaw('LENGTH(kode_alternatif) ASC, kode_alternatif ASC')
                ->get();
        }

        return $alternatifs;
    }

    /**
     * Mengambil daftar alternatif pestisida yang sesuai OPT dengan filter harga (pre-TOPSIS).
     * Alternatif dengan harga NULL dikeluarkan HANYA JIKA budget_max atau budget_min diberikan.
     *
     * @param int $optId
     * @param int|null $budgetMin Harga minimum (Rupiah). Null = tidak ada batas bawah.
     * @param int|null $budgetMax Harga maksimum (Rupiah). Null = tidak ada batas atas.
     * @return Collection Alternatif yang lolos filter, beserta flag hasBudgetFilter
     */
    public function getPesticidesByOptWithBudget(int $optId, ?int $budgetMin = null, ?int $budgetMax = null): Collection
    {
        $all = $this->getPesticidesByOpt($optId);

        // Jika tidak ada filter budget sama sekali, kembalikan semua
        if ($budgetMin === null && $budgetMax === null) {
            return $all;
        }

        // Filter berdasarkan harga — hanya alternatif yang harganya terisi dan dalam range
        return $all->filter(function ($alt) use ($budgetMin, $budgetMax) {
            if ($alt->harga === null) {
                // Pestisida tanpa data harga: keluarkan dari hasil saat budget aktif
                return false;
            }
            if ($budgetMin !== null && $alt->harga < $budgetMin) {
                return false;
            }
            if ($budgetMax !== null && $alt->harga > $budgetMax) {
                return false;
            }
            return true;
        })->values();
    }

    /**
     * Memproses kalkulasi rekomendasi objektif (menggunakan bobot AHP pakar/admin dari database).
     *
     * @param int $varietasId
     * @param int $optId
     * @return array
     */
    public function getObjectiveRecommendation(int $varietasId, int $optId): array
    {
        $varietas = VarietasPadi::find($varietasId);
        $opt = Opt::find($optId);

        if (!$varietas || !$opt) {
            return [
                'status' => 'error',
                'message' => 'Varietas padi atau OPT tidak ditemukan.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        $alternatifs = $this->getPesticidesByOpt($optId);
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        if ($alternatifs->isEmpty()) {
            return [
                'status' => 'empty',
                'message' => 'Belum tersedia data pestisida yang sesuai dengan sasaran hama/penyakit yang dipilih.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
                'alternatifs' => $alternatifs,
                'kriterias' => $kriterias
            ];
        }

        // Ambil bobot kriteria objektif dari database
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

        if (count($bobotKriterias) < $kriterias->count()) {
            return [
                'status' => 'error',
                'message' => 'Bobot kriteria admin belum lengkap. Silakan hubungi administrator.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt
            ];
        }

        // Filter hanya alternatif yang memiliki nilai kriteria lengkap di database
        $validAlternatifs = $this->filterCompleteAlternatifs($alternatifs, $kriterias);
        if ($validAlternatifs->isEmpty()) {
            return [
                'status' => 'error',
                'message' => 'Data penilaian kriteria untuk pestisida sasaran OPT ini belum lengkap diisi oleh administrator.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        // Bangun matriks keputusan X
        $matrixInput = $this->buildDecisionMatrix($validAlternatifs, $kriterias);

        // Jalankan perhitungan TOPSIS
        $topsisResult = $this->topsisService->hitung(
            $validAlternatifs,
            $kriterias,
            $matrixInput,
            $bobotKriterias
        );

        return [
            'status' => 'success',
            'varietas' => $varietas,
            'opt' => $opt,
            'alternatifs' => $validAlternatifs,
            'kriterias' => $kriterias,
            'bobot_kriterias' => $bobotKriterias,
            'rankings' => $topsisResult['rankings'],
            'matrix_x' => $topsisResult['matrix_x'],
            'matrix_r' => $topsisResult['matrix_r'],
            'matrix_v' => $topsisResult['matrix_v'],
            'ideal_positive' => $topsisResult['ideal_positive'],
            'ideal_negative' => $topsisResult['ideal_negative'],
            'distances' => $topsisResult['distances']
        ];
    }

    /**
     * Memproses kalkulasi rekomendasi objektif dengan filter harga PRE-TOPSIS.
     * TopsisService dan AhpService tidak dimodifikasi sama sekali.
     *
     * @param int $varietasId
     * @param int $optId
     * @param int|null $budgetMin Batas bawah harga (Rupiah). Null = tidak ada batas.
     * @param int|null $budgetMax Batas atas harga (Rupiah). Null = tidak ada batas.
     * @return array
     */
    public function getObjectiveRecommendationWithBudget(int $varietasId, int $optId, ?int $budgetMin = null, ?int $budgetMax = null): array
    {
        $varietas = VarietasPadi::find($varietasId);
        $opt = Opt::find($optId);

        if (!$varietas || !$opt) {
            return [
                'status' => 'error',
                'message' => 'Varietas padi atau OPT tidak ditemukan.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        // Ambil semua pestisida untuk OPT ini terlebih dahulu (tanpa filter budget)
        $allAlternatifs = $this->getPesticidesByOpt($optId);
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        if ($allAlternatifs->isEmpty()) {
            return [
                'status' => 'empty',
                'message' => 'Belum tersedia data pestisida yang sesuai dengan sasaran hama/penyakit yang dipilih.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
                'total_tanpa_filter' => 0,
            ];
        }

        // Terapkan filter budget PRE-TOPSIS (hanya jika ada budget)
        $alternatifs = $this->getPesticidesByOptWithBudget($optId, $budgetMin, $budgetMax);
        $totalTanpaFilter = $allAlternatifs->count();

        if ($alternatifs->isEmpty()) {
            // Tidak ada yang lolos filter budget
            return [
                'status' => 'no_budget_match',
                'message' => 'Tidak ditemukan pestisida yang sesuai OPT dalam rentang anggaran yang diberikan.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
                'total_tanpa_filter' => $totalTanpaFilter,
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
            ];
        }

        // Filter hanya alternatif yang memiliki nilai kriteria lengkap di database
        $validAlternatifs = $this->filterCompleteAlternatifs($alternatifs, $kriterias);
        if ($validAlternatifs->isEmpty()) {
            return [
                'status' => 'error',
                'message' => 'Data penilaian kriteria untuk pestisida sasaran OPT ini belum lengkap diisi oleh administrator.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        // Ambil bobot kriteria objektif dari database
        $bobotKriterias = BobotKriteria::pluck('bobot', 'kriteria_id')->toArray();

        if (count($bobotKriterias) < $kriterias->count()) {
            return [
                'status' => 'error',
                'message' => 'Bobot kriteria admin belum lengkap. Silakan hubungi administrator.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        // Bangun matriks keputusan X dari alternatif yang sudah difilter budget & lengkap
        $matrixInput = $this->buildDecisionMatrix($validAlternatifs, $kriterias);

        // Jalankan perhitungan TOPSIS (service tidak dimodifikasi)
        $topsisResult = $this->topsisService->hitung(
            $validAlternatifs,
            $kriterias,
            $matrixInput,
            $bobotKriterias
        );

        return [
            'status' => 'success',
            'varietas' => $varietas,
            'opt' => $opt,
            'alternatifs' => $validAlternatifs,
            'kriterias' => $kriterias,
            'bobot_kriterias' => $bobotKriterias,
            'rankings' => $topsisResult['rankings'],
            'total_tanpa_filter' => $totalTanpaFilter,
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
            'matrix_x' => $topsisResult['matrix_x'],
            'matrix_r' => $topsisResult['matrix_r'],
            'matrix_v' => $topsisResult['matrix_v'],
            'ideal_positive' => $topsisResult['ideal_positive'],
            'ideal_negative' => $topsisResult['ideal_negative'],
            'distances' => $topsisResult['distances'],
        ];
    }

    /**
     * Memproses kalkulasi rekomendasi subjektif (menggunakan bobot kriteria AHP dari petani).
    /**
     * Memproses kalkulasi rekomendasi subjektif (menggunakan bobot kriteria AHP dari petani).
     * Mendukung filter anggaran (budget) opsional.
     *
     * @param int $varietasId
     * @param int $optId
     * @param array $userWeights
     * @param array|null $ahpDetails
     * @param int|null $budgetMin Batas bawah harga (Rupiah, opsional)
     * @param int|null $budgetMax Batas atas harga (Rupiah, opsional)
     * @return array
     */
    public function getSubjectiveRecommendation(
        int $varietasId,
        int $optId,
        array $userWeights,
        ?array $ahpDetails = null,
        ?int $budgetMin = null,
        ?int $budgetMax = null
    ): array {
        $varietas = VarietasPadi::find($varietasId);
        $opt = Opt::find($optId);

        if (!$varietas || !$opt) {
            return [
                'status' => 'error',
                'message' => 'Varietas padi atau OPT tidak ditemukan.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        $allAlternatifs = $this->getPesticidesByOpt($optId);
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        if ($allAlternatifs->isEmpty()) {
            return [
                'status' => 'empty',
                'message' => 'Belum tersedia data pestisida yang sesuai dengan sasaran hama/penyakit yang dipilih.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
                'alternatifs' => $allAlternatifs,
                'kriterias' => $kriterias
            ];
        }

        // Terapkan filter budget jika diberikan
        $alternatifs = $this->getPesticidesByOptWithBudget($optId, $budgetMin, $budgetMax);
        $totalTanpaFilter = $allAlternatifs->count();

        if ($alternatifs->isEmpty()) {
            return [
                'status' => 'no_budget_match',
                'message' => 'Tidak ditemukan pestisida yang sesuai OPT dalam rentang anggaran yang diberikan.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
                'total_tanpa_filter' => $totalTanpaFilter,
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
            ];
        }

        // Filter hanya alternatif yang memiliki nilai kriteria lengkap di database
        $validAlternatifs = $this->filterCompleteAlternatifs($alternatifs, $kriterias);
        if ($validAlternatifs->isEmpty()) {
            return [
                'status' => 'error',
                'message' => 'Data penilaian kriteria untuk pestisida sasaran OPT ini belum lengkap diisi oleh administrator.',
                'rankings' => [],
                'varietas' => $varietas,
                'opt' => $opt,
            ];
        }

        // Bangun matriks keputusan X
        $matrixInput = $this->buildDecisionMatrix($validAlternatifs, $kriterias);

        // Jalankan perhitungan TOPSIS dengan bobot petani
        $topsisResult = $this->topsisService->hitung(
            $validAlternatifs,
            $kriterias,
            $matrixInput,
            $userWeights
        );

        return [
            'status' => 'success',
            'varietas' => $varietas,
            'opt' => $opt,
            'alternatifs' => $validAlternatifs,
            'kriterias' => $kriterias,
            'bobot_user' => $userWeights,
            'ahp_user_details' => $ahpDetails,
            'total_tanpa_filter' => $totalTanpaFilter,
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
            'rankings' => $topsisResult['rankings'],
            'matrix_x' => $topsisResult['matrix_x'],
            'matrix_r' => $topsisResult['matrix_r'],
            'matrix_v' => $topsisResult['matrix_v'],
            'ideal_positive' => $topsisResult['ideal_positive'],
            'ideal_negative' => $topsisResult['ideal_negative'],
            'distances' => $topsisResult['distances']
        ];
    }

    /**
     * Memfilter alternatif yang memiliki seluruh nilai kriteria lengkap (tanpa nilai null).
     *
     * @param Collection $alternatifs
     * @param Collection $kriterias
     * @return Collection
     */
    public function filterCompleteAlternatifs(Collection $alternatifs, Collection $kriterias): Collection
    {
        $kriteriaCount = $kriterias->count();
        if ($kriteriaCount === 0) {
            return collect();
        }

        $kriteriaIds = $kriterias->pluck('id')->toArray();

        return $alternatifs->filter(function ($alt) use ($kriteriaIds, $kriteriaCount) {
            $filledCount = NilaiAlternatif::where('alternatif_id', $alt->id)
                ->whereIn('kriteria_id', $kriteriaIds)
                ->whereNotNull('nilai')
                ->count();
            return $filledCount === $kriteriaCount;
        })->values();
    }

    /**
     * Membangun matriks keputusan X dari tabel nilai_alternatifs
     */
    protected function buildDecisionMatrix($alternatifs, $kriterias): array
    {
        $matrixInput = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $val = NilaiAlternatif::where('alternatif_id', $alt->id)
                    ->where('kriteria_id', $krit->id)
                    ->value('nilai');
                $matrixInput[$alt->id][$krit->id] = $val !== null ? (float) $val : 0.0;
            }
        }
        return $matrixInput;
    }
}
