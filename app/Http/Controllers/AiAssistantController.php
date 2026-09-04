<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\Alternatif;
use App\Models\BahanAktif;
use App\Models\VarietasOpt;
use App\Services\AiAssistantService;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

/**
 * Controller untuk mengelola interaksi Chatbot AI Assistant Rekomendasi Pestisida Padi.
 * Menghubungkan dialog percakapan natural dan interaktif petani dengan Database Master dan Algoritma SPK (AHP-TOPSIS).
 */
class AiAssistantController extends Controller
{
    protected AiAssistantService $aiService;
    protected RecommendationService $recommendationService;

    public function __construct(AiAssistantService $aiService, RecommendationService $recommendationService)
    {
        $this->aiService = $aiService;
        $this->recommendationService = $recommendationService;
    }

    /**
     * Menampilkan antarmuka percakapan AI Assistant Rekomendasi Pestisida.
     */
    public function index(Request $request)
    {
        $varietasList = VarietasPadi::orderBy('nama_varietas', 'asc')->get();
        $optsList = Opt::orderBy('jenis_opt', 'asc')->orderBy('nama_opt', 'asc')->get();

        // Quick prompts interaktif ramah petani (termasuk contoh budget)
        $quickPrompts = [
            'Saya menanam Inpari 32 dan terserang Wereng Batang Cokelat.',
            'Padi Ciherang saya kena Penggerek Batang, budget 70 ribu.',
            'Ada pestisida untuk Blas daun yang harganya di bawah 100 ribu?',
            'Bandingkan Virtako dengan Prevathon.',
            'Kenapa produk peringkat pertama menjadi rekomendasi utama?',
            'Bagaimana cara sistem SPK menghitung rekomendasi AHP dan TOPSIS?',
        ];

        $sessionContext = session('ai_context', []);
        $chatHistory = session('ai_chat_history', []);

        return view('ai-assistant.index', compact('varietasList', 'optsList', 'quickPrompts', 'sessionContext', 'chatHistory'));
    }

    /**
     * Endpoint API untuk memproses percakapan interaktif petani secara bertahap (Fetch AJAX).
     */
    public function chat(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Pesan pertanyaan tidak boleh kosong.',
            'message.max'      => 'Pesan maksimal 1000 karakter.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first('message'),
                'errors'  => $validator->errors()
            ], 422);
        }

        $userMessage = trim($request->input('message'));
        $context     = session('ai_context', []);
        $chatHistory = session('ai_chat_history', []);

        // ----------------------------------------------------------------
        // 1. Ekstraksi Intent dan Entitas (Gemini API atau Fallback Lokal)
        // ----------------------------------------------------------------
        $extracted = $this->aiService->extractIntentAndEntities($userMessage, $context);
        $intent    = $extracted['intent'] ?? 'tidak_dikenali';

        // ----------------------------------------------------------------
        // 2. Validasi Entitas ke Database Master (Anti-Halusinasi)
        // ----------------------------------------------------------------
        $varietas   = null;
        $opt        = null;
        $pestisida  = null;
        $pestisida2 = null;
        $bahanAktif = null;

        // Varietas: prioritaskan dari pesan baru, fallback ke context session
        $rawVarietas = $extracted['varietas'] ?? $context['varietas'] ?? null;
        if (!empty($rawVarietas)) {
            $varietas = VarietasPadi::where('nama_varietas', 'LIKE', '%' . $rawVarietas . '%')
                ->orWhere('kode_varietas', 'LIKE', '%' . $rawVarietas . '%')
                ->first();
            if (!$varietas) {
                $firstWord = explode(' ', trim($rawVarietas))[0];
                $varietas  = VarietasPadi::where('nama_varietas', 'LIKE', '%' . $firstWord . '%')->first();
            }
        }

        // OPT: prioritaskan dari pesan baru, fallback ke context session
        $rawOpt = $extracted['opt'] ?? $context['opt'] ?? null;
        if (!empty($rawOpt)) {
            $opt = Opt::where('nama_opt', 'LIKE', '%' . $rawOpt . '%')
                ->orWhere('kode_opt', 'LIKE', '%' . $rawOpt . '%')
                ->first();
            if (!$opt) {
                $firstWord = explode(' ', trim($rawOpt))[0];
                $opt       = Opt::where('nama_opt', 'LIKE', '%' . $firstWord . '%')->first();
            }
        }

        // Pestisida pertama (untuk info atau perbandingan)
        if (!empty($extracted['pestisida'])) {
            $pestisida = Alternatif::where('nama_pestisida', 'LIKE', '%' . $extracted['pestisida'] . '%')
                ->orWhere('kode_alternatif', 'LIKE', '%' . $extracted['pestisida'] . '%')
                ->first();
        }

        // Pestisida kedua (untuk intent perbandingan spesifik dua produk)
        if (!empty($extracted['pestisida_kedua'])) {
            $pestisida2 = Alternatif::where('nama_pestisida', 'LIKE', '%' . $extracted['pestisida_kedua'] . '%')
                ->orWhere('kode_alternatif', 'LIKE', '%' . $extracted['pestisida_kedua'] . '%')
                ->first();
        }

        // Bahan Aktif
        if (!empty($extracted['bahan_aktif'])) {
            $bahanAktif = BahanAktif::where('nama_bahan_aktif', 'LIKE', '%' . $extracted['bahan_aktif'] . '%')
                ->orWhere('kode_bahan_aktif', 'LIKE', '%' . $extracted['bahan_aktif'] . '%')
                ->first();
        }

        // ----------------------------------------------------------------
        // 3. Ekstraksi Budget dari Pesan Baru (Prioritaskan pesan baru, fallback ke session)
        // ----------------------------------------------------------------
        $budgetMin = $extracted['budget_min'] ?? null;
        $budgetMax = $extracted['budget_max'] ?? null;

        // Jika pesan baru tidak mengandung budget, gunakan budget dari session (memori percakapan)
        if ($budgetMin === null && isset($context['budget_min'])) {
            $budgetMin = (int) $context['budget_min'];
        }
        if ($budgetMax === null && isset($context['budget_max'])) {
            $budgetMax = (int) $context['budget_max'];
        }

        // Normalisasi ke integer atau null
        $budgetMin = $budgetMin ? (int) $budgetMin : null;
        $budgetMax = $budgetMax ? (int) $budgetMax : null;

        // ----------------------------------------------------------------
        // 4. Bangun Grounded Data
        // ----------------------------------------------------------------
        $groundedData = [
            'intent'         => $intent,
            'user_query'     => $userMessage,
            'preferensi'     => $extracted['preferensi'] ?? null,
            'varietas'       => $varietas ? $varietas->toArray() : null,
            'opt'            => $opt ? $opt->toArray() : null,
            'pestisida'      => $pestisida ? $this->formatPestisidaForGrounded($pestisida) : null,
            'pestisida_kedua'=> $pestisida2 ? $this->formatPestisidaForGrounded($pestisida2) : null,
            'bahan_aktif'    => $bahanAktif ? $bahanAktif->toArray() : null,
            'rankings'       => $context['last_rankings'] ?? [],
            'related_opts'   => [],
            'pesticide_count'=> 0,
            'budget_min'     => $budgetMin,
            'budget_max'     => $budgetMax,
        ];

        // ----------------------------------------------------------------
        // 5. Eksekusi Logika Berdasarkan Intent
        // ----------------------------------------------------------------
        $hasBudget = $budgetMin !== null || $budgetMax !== null;

        if (in_array($intent, ['rekomendasi_pestisida', 'mencari_berdasarkan_harga']) ||
            ($intent === 'tidak_dikenali' && ($varietas || $opt))) {

            $groundedData['intent'] = 'rekomendasi_pestisida';

            if ($varietas && $opt) {
                // Alur Lengkap: Varietas + OPT tersedia → hitung TOPSIS
                if ($hasBudget) {
                    $recResult = $this->recommendationService->getObjectiveRecommendationWithBudget(
                        (int) $varietas->id, (int) $opt->id, $budgetMin, $budgetMax
                    );
                } else {
                    $recResult = $this->recommendationService->getObjectiveRecommendation(
                        (int) $varietas->id, (int) $opt->id
                    );
                }

                if ($recResult['status'] === 'success') {
                    $groundedData['rankings']       = $this->enrichRankingsWithPrice($recResult['rankings']);
                    $groundedData['total_alternatif'] = count($recResult['rankings']);
                    $context['last_rankings']       = $groundedData['rankings'];
                } elseif ($recResult['status'] === 'no_budget_match') {
                    $groundedData['intent']              = 'no_budget_match';
                    $groundedData['total_tanpa_filter']  = $recResult['total_tanpa_filter'] ?? 0;
                }

                // Update context session
                $context['varietas']    = $varietas->nama_varietas;
                $context['varietas_id'] = $varietas->id;
                $context['opt']         = $opt->nama_opt;
                $context['opt_id']      = $opt->id;

            } elseif ($varietas && !$opt) {
                // Varietas diketahui, OPT belum → Tanya OPT secara interaktif
                $availableOpts = $this->recommendationService->getAvailableOptByVarietas((int) $varietas->id);
                $groundedData['related_opts'] = $availableOpts->map(fn($o) => [
                    'id'        => $o->id,
                    'nama_opt'  => $o->nama_opt,
                    'jenis_opt' => $o->jenis_opt,
                    'status'    => $o->pivot->status ?? 'Dapat terserang'
                ])->toArray();

                $context['varietas']    = $varietas->nama_varietas;
                $context['varietas_id'] = $varietas->id;

            } elseif (!$varietas && $opt) {
                // OPT diketahui, Varietas belum → Tanya Varietas secara interaktif
                $context['opt']    = $opt->nama_opt;
                $context['opt_id'] = $opt->id;
            }

        } elseif ($intent === 'membandingkan_pestisida_spesifik' && $pestisida && $pestisida2) {
            // Perbandingan dua produk spesifik dari DB
            $groundedData['pestisida']       = $this->formatPestisidaForGrounded($pestisida);
            $groundedData['pestisida_kedua'] = $this->formatPestisidaForGrounded($pestisida2);

        } elseif ($intent === 'penjelasan_kenapa' || $intent === 'perbandingan_pestisida') {
            // Jelaskan berdasarkan ranking terakhir di session
            if (!empty($context['last_rankings'])) {
                $groundedData['rankings'] = $context['last_rankings'];
            } elseif ($varietas && $opt) {
                $recResult = $this->recommendationService->getObjectiveRecommendation((int) $varietas->id, (int) $opt->id);
                if ($recResult['status'] === 'success') {
                    $groundedData['rankings'] = $this->enrichRankingsWithPrice($recResult['rankings']);
                    $context['last_rankings'] = $groundedData['rankings'];
                }
            }

        } elseif ($intent === 'informasi_varietas' && $varietas) {
            $relatedOpts = VarietasOpt::where('varietas_id', $varietas->id)
                ->with('opt')
                ->get()
                ->map(fn($vo) => [
                    'nama_opt'   => $vo->opt->nama_opt ?? 'Hama/Penyakit',
                    'status'     => $vo->status,
                    'keterangan' => $vo->keterangan
                ])->toArray();
            $groundedData['related_opts'] = $relatedOpts;
            $context['varietas']    = $varietas->nama_varietas;
            $context['varietas_id'] = $varietas->id;

        } elseif ($intent === 'informasi_opt' && $opt) {
            $pesticides = $this->recommendationService->getPesticidesByOpt($opt->id);
            $groundedData['pesticide_count'] = $pesticides->count();
            $context['opt']    = $opt->nama_opt;
            $context['opt_id'] = $opt->id;
        }

        // ----------------------------------------------------------------
        // 6. Simpan Budget ke Context Session (memori percakapan)
        // ----------------------------------------------------------------
        if ($budgetMin !== null) {
            $context['budget_min'] = $budgetMin;
        }
        if ($budgetMax !== null) {
            $context['budget_max'] = $budgetMax;
        }

        // ----------------------------------------------------------------
        // 7. Generate Respons Naratif melalui AI (Gemini atau Fallback Lokal)
        // ----------------------------------------------------------------
        $reply = $this->aiService->generateGroundedResponse($userMessage, $groundedData, $chatHistory);

        // ----------------------------------------------------------------
        // 8. Simpan Riwayat Percakapan ke Session (Maks. 20 pesan = 10 giliran)
        // ----------------------------------------------------------------
        $chatHistory[] = ['role' => 'user',      'content' => $userMessage, 'timestamp' => now()->toIso8601String()];
        $chatHistory[] = ['role' => 'assistant', 'content' => $reply,       'timestamp' => now()->toIso8601String(), 'intent' => $groundedData['intent']];

        if (count($chatHistory) > 20) {
            $chatHistory = array_slice($chatHistory, -20);
        }

        session([
            'ai_context'      => $context,
            'ai_chat_history' => $chatHistory,
        ]);

        return response()->json([
            'status'   => 'success',
            'reply'    => $reply,
            'intent'   => $groundedData['intent'],
            'extracted' => [
                'varietas'   => $varietas ? $varietas->nama_varietas : null,
                'opt'        => $opt ? $opt->nama_opt : null,
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
                'preferensi' => $extracted['preferensi'] ?? null,
            ],
            'rankings' => array_slice($groundedData['rankings'] ?? [], 0, 5),
            'context'  => $context,
        ]);
    }

    /**
     * Mereset riwayat percakapan dan konteks sesi AI Assistant.
     */
    public function reset(Request $request)
    {
        session()->forget(['ai_context', 'ai_chat_history']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Percakapan berhasil direset.'
            ]);
        }

        return redirect()->route('ai.assistant')->with('success', 'Percakapan berhasil direset.');
    }

    /**
     * Tambahkan informasi harga ke setiap ranking dari TOPSIS.
     * Ambil data harga langsung dari tabel alternatifs (bukan mengarang).
     */
    protected function enrichRankingsWithPrice(array $rankings): array
    {
        $ids = array_column($rankings, 'id');
        $priceMap = Alternatif::whereIn('id', $ids)
            ->get(['id', 'harga', 'ukuran_kemasan', 'satuan_kemasan', 'tanggal_update_harga'])
            ->keyBy('id');

        return array_map(function ($rank) use ($priceMap) {
            $alt = $priceMap[$rank['id']] ?? null;
            if ($alt) {
                $rank['harga']              = $alt->harga;
                $rank['ukuran_kemasan']     = $alt->ukuran_kemasan;
                $rank['satuan_kemasan']     = $alt->satuan_kemasan;
                $rank['tanggal_update_harga'] = $alt->tanggal_update_harga
                    ? $alt->tanggal_update_harga->format('d F Y')
                    : null;
                // Hitung harga per satuan kemasan jika keduanya terisi
                if ($alt->harga && $alt->ukuran_kemasan && $alt->ukuran_kemasan > 0) {
                    $rank['harga_per_satuan'] = round($alt->harga / $alt->ukuran_kemasan, 0);
                } else {
                    $rank['harga_per_satuan'] = null;
                }
            }
            return $rank;
        }, $rankings);
    }

    /**
     * Format data pestisida lengkap (termasuk harga) untuk grounded data.
     */
    protected function formatPestisidaForGrounded(Alternatif $alt): array
    {
        $data = $alt->toArray();
        // Tambahkan harga per satuan jika tersedia
        if ($alt->harga && $alt->ukuran_kemasan && $alt->ukuran_kemasan > 0) {
            $data['harga_per_satuan'] = round($alt->harga / $alt->ukuran_kemasan, 0);
        } else {
            $data['harga_per_satuan'] = null;
        }
        // Format tanggal
        if ($alt->tanggal_update_harga) {
            $data['tanggal_update_harga'] = $alt->tanggal_update_harga->format('d F Y');
        }
        return $data;
    }
}
