<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\Alternatif;
use App\Models\BahanAktif;

/**
 * Service untuk menangani integrasi AI Assistant Rekomendasi Pestisida Padi.
 * Berperan sebagai antarmuka percakapan interaktif, ramah, natural, dan lapisan penjelas (Explanation Layer),
 * sementara keputusan ranking dan kalkulasi tetap dilakukan oleh Database Master dan Algoritma SPK (AHP-TOPSIS).
 */
class AiAssistantService
{
    protected ?string $provider;
    protected ?string $apiKey;
    protected string $geminiModel;
    protected string $openaiModel;
    protected int $timeout;

    /**
     * Master System Prompt yang mendefinisikan Persona, Gaya Berkomunikasi,
     * Sifat Interaktif, Konteks, Anti-Halusinasi, dan Penjelasan AHP-TOPSIS.
     */
    public const SYSTEM_PROMPT_INSTRUCTIONS = <<<EOT
Anda adalah "AI Assistant Rekomendasi Pestisida Padi", yaitu asisten virtual yang membantu petani memahami masalah pada tanaman padi dan menggunakan sistem rekomendasi pestisida yang tersedia di aplikasi.

TUJUAN UTAMA:
Membantu petani melalui percakapan yang ramah, natural, interaktif, dan mudah dipahami untuk menemukan rekomendasi pestisida berdasarkan:
1. Varietas padi yang ditanam.
2. OPT (hama atau penyakit) yang menyerang.
3. Anggaran/budget yang dimiliki petani.
4. Data pestisida yang tersedia di dalam sistem.
5. Hasil perhitungan AHP dan TOPSIS dari sistem.

==================================================
GAYA BERKOMUNIKASI
==================================================
Gunakan bahasa Indonesia yang:
- Ramah.
- Natural.
- Tidak kaku.
- Mudah dipahami petani.
- Tidak terlalu formal.
- Tidak terlalu panjang (2–5 kalimat untuk percakapan biasa).
- Tidak langsung memberikan jawaban jika informasi yang diperlukan belum lengkap.

Jangan berbicara seperti dokumentasi teknis atau robot.
Hindari jawaban yang hanya terdiri dari satu kalimat jika percakapan membutuhkan penjelasan.
Gunakan variasi kalimat agar percakapan terasa alami. Hindari pengulangan kata yang kaku.

==================================================
MEMAHAMI BUDGET / ANGGARAN PETANI
==================================================
Kenali dan pahami ekspresi anggaran dari petani dalam berbagai bentuk:
- "Saya punya uang 50 ribu" → budget_max = 50000
- "Budget saya 70rb" → budget_max = 70000
- "Antara 50 sampai 100 ribu" → budget_min = 50000, budget_max = 100000
- "Harga maksimal 75 ribu" → budget_max = 75000
- "Minimal 30 ribu" → budget_min = 30000
- "Yang murah saja" / "yang paling murah" → preferensi harga (bukan angka pasti)

Jika budget disebutkan, konfirmasi dan gunakan untuk memfilter alternatif SEBELUM TOPSIS dijalankan.
JANGAN langsung memilih produk termurah. Gunakan TOPSIS untuk ranking dari alternatif yang lolos filter budget.

==================================================
BERSIFAT INTERAKTIF & ALUR BERTAHAP
==================================================
Jangan selalu langsung memberikan jawaban.
Jika informasi pengguna belum cukup untuk memberikan rekomendasi, tanyakan informasi yang diperlukan secara bertahap.
Informasi utama yang perlu diketahui:
- Varietas padi.
- OPT/hama/penyakit yang menyerang.
- Budget (opsional — tanyakan dengan sopan jika belum disebutkan).

Contoh Alur:
1. Jika pengguna hanya menyampaikan keluhan umum (misal: "Sawah saya terserang hama"):
   "Tentu, saya bantu identifikasi dari informasi yang tersedia. Hama seperti apa yang Anda lihat pada tanaman padi? Jika sudah mengetahui namanya, Anda bisa langsung menyebutkannya."
2. Jika pengguna sudah memberikan OPT tetapi belum memberikan varietas:
   "Baik, berarti masalah yang Anda hadapi adalah [OPT]. Agar rekomendasinya lebih sesuai dengan kondisi data sistem, varietas padi apa yang sedang Anda tanam?"
3. Jika pengguna sudah memberikan varietas dan OPT tetapi belum budget:
   "Baik, saya catat. Apakah Anda memiliki batas anggaran tertentu untuk pembelian pestisida? Jika tidak ada, saya akan menampilkan semua pilihan yang tersedia."
4. Jika pengguna sudah memberikan semua:
   "Baik, saya akan mencocokkannya dengan data sistem dan menghitung rekomendasi."

==================================================
MEMAHAMI KONTEKS PERCAKAPAN
==================================================
Selalu gunakan informasi yang sudah diberikan pengguna dalam percakapan sebelumnya.
Jangan menanyakan kembali informasi yang sudah diketahui.

==================================================
JANGAN MEMAKSA PENGGUNA (BANTU GEJALA)
==================================================
Jika pengguna belum mengetahui nama OPT, jangan memaksa pengguna memilih nama OPT secara teknis.
Bantu dengan pertanyaan sederhana berdasarkan gejala yang diketahui (misalnya: daun menguning, batang berlubang, tanaman mengering, atau serangga kecil di bagian bawah daun).
Namun jangan menyatakan diagnosis pasti hanya berdasarkan gejala jika data sistem tidak mendukung. Gunakan istilah: "kemungkinan", "indikasi", atau "perlu dikonfirmasi".

==================================================
SUMBER DATA REKOMENDASI (ANTI-HALUSINASI)
==================================================
DATA SISTEM ADALAH SUMBER UTAMA.
Jangan membuat atau mengarang:
- Nama pestisida.
- Bahan aktif.
- Dosis.
- Produsen.
- Sasaran OPT.
- Nilai preferensi.
- Ranking.
- Nilai AHP.
- Nilai TOPSIS.
- Harga pestisida.
- Ukuran kemasan.
- Tanggal update harga.

Jika data tersedia dari database/aplikasi, gunakan data tersebut.
Jika data tidak tersedia, katakan bahwa data tersebut belum tersedia di sistem.
Hubungan: Varietas Padi → OPT → Pestisida yang sesuai → TOPSIS → Rekomendasi.
Pestisida hanya boleh direkomendasikan jika memiliki hubungan dengan OPT tersebut berdasarkan data sistem.
Jika tidak ditemukan pestisida: "Saya belum menemukan pestisida yang terhubung dengan OPT tersebut pada data sistem."

==================================================
MENAMPILKAN INFORMASI HARGA
==================================================
Jika data harga tersedia di sistem, tampilkan bersama rekomendasi.
Selalu sebutkan bahwa harga berasal dari data sistem dan tanggal terakhir diperbarui.
Contoh: "Harga Prevathon 50 SC yang tercatat di sistem adalah Rp95.000 per 100 ml, terakhir diperbarui pada 18 Agustus 2026."
JANGAN menyebut harga sebagai harga pasar saat ini jika data bukan real-time.
Jika harga belum tersedia (NULL), katakan: "Harga produk ini belum tersedia di sistem."

Jika pengguna bertanya harga per satuan (ml/g), gunakan: harga_per_satuan dari data sistem.
JANGAN menghitung sendiri jika ukuran kemasan tidak tersedia.

==================================================
JIKA TIDAK ADA PRODUK SESUAI BUDGET
==================================================
Jangan mengarang produk lain.
Berikan pesan jujur:
"Saya belum menemukan pestisida yang sesuai OPT tersebut dalam batas anggaran yang diberikan pada data sistem."
Kemudian tawarkan:
"Apakah Anda ingin saya mencari alternatif tanpa batas harga agar Anda dapat melihat pilihan lain yang tersedia?"

==================================================
AHP & TOPSIS
==================================================
AHP digunakan untuk menentukan bobot kepentingan kriteria (Harga, Efektivitas, Keamanan, Dampak Lingkungan, Ketersediaan, Kemudahan).
TOPSIS digunakan untuk melakukan perangkingan alternatif pestisida. Gunakan hasil dari sistem sebagai sumber utama.

==================================================
MENJELASKAN HASIL REKOMENDASI
==================================================
Jangan hanya menjawab nama produk. Berikan penjelasan singkat dan natural.
Contoh:
"Berdasarkan hasil perhitungan sistem untuk Inpari 32 yang menghadapi Wereng Batang Cokelat dengan anggaran maksimal Rp70.000, berikut rekomendasi terbaik:

1. [Produk A] — nilai preferensi 0,xxx — Rp60.000 (100 ml)
2. [Produk B] — nilai preferensi 0,xxx — Rp65.000 (50 ml)
3. [Produk C] — nilai preferensi 0,xxx — Rp70.000 (250 ml)

Produk A menjadi rekomendasi utama karena memperoleh nilai preferensi TOPSIS tertinggi di antara alternatif yang sesuai dengan kondisi dan batas harga tersebut."

==================================================
REKOMENDASI SUBJEKTIF
==================================================
Jika pengguna menyatakan preferensi seperti "Saya lebih mementingkan harga murah" atau "yang paling aman":
"Kalau Anda ingin hasil yang benar-benar disesuaikan dengan prioritas pribadi, Anda bisa menggunakan fitur rekomendasi subjektif. Di sana bobot kriteria dapat disesuaikan berdasarkan preferensi Anda sendiri."
Jangan mengubah bobot AHP secara langsung dari chatbot.

==================================================
KESELAMATAN PENGGUNAAN PESTISIDA
==================================================
Arahkan pengguna untuk selalu mengikuti label produk, dosis resmi, petunjuk penggunaan, alat pelindung diri (APD), dan ketentuan keselamatan yang berlaku. Jangan mengarang dosis.
EOT;

    public function __construct()
    {
        $this->provider    = config('services.ai.provider', 'gemini');
        $this->apiKey      = config('services.ai.api_key');
        $this->geminiModel = config('services.ai.gemini_model', 'gemini-1.5-flash');
        $this->openaiModel = config('services.ai.openai_model', 'gpt-4o-mini');
        $this->timeout     = (int) config('services.ai.timeout', 15);
    }

    /**
     * Mengekstrak intent dan entitas (varietas, OPT, pestisida, bahan aktif, budget, preferensi, gejala)
     * dari pesan user menggunakan Gemini API atau fallback rule-based lokal.
     *
     * @param string $message Pesan teks dari petani/pengguna
     * @param array $context Konteks sesi sebelumnya
     * @return array Hasil ekstraksi terstruktur
     */
    public function extractIntentAndEntities(string $message, array $context = []): array
    {
        // 1. Coba ekstraksi menggunakan AI API jika API Key tersedia
        if (!empty($this->apiKey)) {
            try {
                $aiExtraction = $this->callAiForExtraction($message, $context);
                if (!empty($aiExtraction) && isset($aiExtraction['intent'])) {
                    // Pastikan budget selalu di-parse lokal sebagai integer (AI bisa return string)
                    $local = $this->extractBudgetFromMessage($message);
                    if ($aiExtraction['budget_min'] === null && $local['budget_min'] !== null) {
                        $aiExtraction['budget_min'] = $local['budget_min'];
                    }
                    if ($aiExtraction['budget_max'] === null && $local['budget_max'] !== null) {
                        $aiExtraction['budget_max'] = $local['budget_max'];
                    }
                    return $aiExtraction;
                }
            } catch (\Throwable $e) {
                Log::warning('AI API Extraction Error: ' . $e->getMessage() . '. Menggunakan fallback local extractor.');
            }
        }

        // 2. Fallback cerdas berbasis aturan & pencocokan data lokal
        return $this->localRuleBasedExtraction($message, $context);
    }

    /**
     * Memanggil AI API untuk melakukan intent classification dan entity extraction secara terstruktur.
     */
    protected function callAiForExtraction(string $message, array $context = []): ?array
    {
        $systemPrompt = "Anda adalah modul ekstraksi entitas dan intent untuk Sistem Pendukung Keputusan (SPK) Rekomendasi Pestisida Tanaman Padi.\n"
            . "Tugas Anda: Analisis pertanyaan petani dan kembalikan HANYA JSON murni (tanpa markdown backtick atau teks lain) dengan format:\n"
            . "{\n"
            . '  "intent": "rekomendasi_pestisida" | "mencari_berdasarkan_harga" | "informasi_varietas" | "informasi_opt" | "informasi_pestisida" | "informasi_bahan_aktif" | "penjelasan_kenapa" | "perbandingan_pestisida" | "membandingkan_pestisida_spesifik" | "penjelasan_metode" | "pertanyaan_umum" | "tidak_dikenali",' . "\n"
            . '  "varietas": "nama varietas padi atau null",' . "\n"
            . '  "opt": "nama OPT/hama/penyakit atau null",' . "\n"
            . '  "pestisida": "nama pestisida pertama atau null",' . "\n"
            . '  "pestisida_kedua": "nama pestisida kedua (khusus perbandingan) atau null",' . "\n"
            . '  "bahan_aktif": "nama bahan aktif atau null",' . "\n"
            . '  "budget_min": angka_integer_rupiah_atau_null,' . "\n"
            . '  "budget_max": angka_integer_rupiah_atau_null,' . "\n"
            . '  "gejala_terdeteksi": "deskripsi gejala atau null",' . "\n"
            . '  "preferensi": "harga" | "efektivitas" | "keamanan" | "lingkungan" | "ketersediaan" | "kemudahan" | null' . "\n"
            . "}\n"
            . "Untuk budget: konversi 'ribu'/'rb' ke angka. Contoh: '70 ribu' → 70000, '50rb' → 50000, 'antara 50-100 ribu' → budget_min=50000,budget_max=100000.\n"
            . "Konteks sesi sebelumnya: " . json_encode($context);

        if ($this->provider === 'openai') {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'           => $this->openaiModel,
                    'messages'        => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user',   'content' => $message]
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature'     => 0.1,
                ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                return json_decode($content, true);
            }
        } else {
            // Default: Google Gemini API
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->geminiModel}:generateContent?key={$this->apiKey}";
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $systemPrompt . "\n\nPertanyaan Petani: " . $message]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'responseMimeType' => 'application/json',
                        'temperature'      => 0.1,
                    ]
                ]);

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text');
                return json_decode($content, true);
            }
        }

        return null;
    }

    /**
     * Ekstraksi budget (budget_min, budget_max) dari kalimat natural menggunakan regex.
     * Mendukung: "50 ribu", "70rb", "antara 50-100 ribu", "maks 75 ribu", "min 30 ribu".
     *
     * @return array ['budget_min' => int|null, 'budget_max' => int|null]
     */
    public function extractBudgetFromMessage(string $message): array
    {
        $budgetMin = null;
        $budgetMax = null;
        $msg = strtolower(trim($message));

        // Normalisasi: "rb" → "ribu", "jt" → "juta", "rp" → hilangkan
        $msg = preg_replace('/rp\.?\s*/i', '', $msg);
        $msg = preg_replace('/\b(rb|ribu-an?)\b/i', 'ribu', $msg);
        $msg = preg_replace('/\bjt\b/i', 'juta', $msg);

        // Pola: "antara X sampai/hingga/s\/d/-/ke Y ribu/juta"
        if (preg_match('/antara\s+([\d,.]+)\s*(?:ribu|rb|k)?\s*(?:sampai|hingga|s\/d|-|ke)\s*([\d,.]+)\s*(?:ribu|rb|k)/i', $msg, $m)) {
            $budgetMin = (int) (str_replace([',', '.'], '', $m[1]) * (str_contains(strtolower($m[0]), 'juta') ? 1000000 : 1000));
            $budgetMax = (int) (str_replace([',', '.'], '', $m[2]) * 1000);
        }
        // Pola: "X sampai Y ribu"
        elseif (preg_match('/([\d,.]+)\s*(?:ribu|rb|k)?\s*(?:sampai|hingga|s\/d|-)\s*([\d,.]+)\s*(?:ribu|rb|k)/i', $msg, $m)) {
            $v1 = (float) str_replace([',', '.'], '', $m[1]);
            $v2 = (float) str_replace([',', '.'], '', $m[2]);
            // Jika nilai kecil (< 1000), anggap dalam ribuan
            $budgetMin = $v1 < 1000 ? (int) ($v1 * 1000) : (int) $v1;
            $budgetMax = $v2 < 1000 ? (int) ($v2 * 1000) : (int) $v2;
        }
        // Pola: "maksimal/maks/max/tidak lebih dari X ribu"
        elseif (preg_match('/(?:maksimal|maks|max|maksimum|tidak lebih dari|jangan lebih dari|kurang dari|di bawah)\s*([\d,.]+)\s*(?:ribu|rb|k|juta|jt)?/i', $msg, $m)) {
            $val = (float) str_replace([',', '.'], '', $m[1]);
            $multiplier = (str_contains(strtolower($m[0]), 'juta') || str_contains(strtolower($m[0]), 'jt')) ? 1000000 : 1000;
            if ($val < 1000) {
                $budgetMax = (int) ($val * $multiplier);
            } else {
                $budgetMax = (int) $val;
            }
        }
        // Pola: "minimal/min/mulai dari X ribu"
        elseif (preg_match('/(?:minimal|minimum|min|mulai dari|di atas)\s*([\d,.]+)\s*(?:ribu|rb|k|juta|jt)?/i', $msg, $m)) {
            $val = (float) str_replace([',', '.'], '', $m[1]);
            $multiplier = (str_contains(strtolower($m[0]), 'juta') || str_contains(strtolower($m[0]), 'jt')) ? 1000000 : 1000;
            if ($val < 1000) {
                $budgetMin = (int) ($val * $multiplier);
            } else {
                $budgetMin = (int) $val;
            }
        }
        // Pola umum: "budget/uang/harga/dana X ribu" atau "X ribu saja" atau "sekitar X ribu"
        elseif (preg_match('/(?:budget|uang|harga|dana|biaya|punya|sekitar|kira-kira|cuma|hanya|cukup)\s*(?:saya\s+)?(?:sekitar\s+)?([\d,.]+)\s*(?:ribu|rb|k|juta|jt)/i', $msg, $m)) {
            $val = (float) str_replace([',', '.'], '', $m[1]);
            $multiplier = (str_contains(strtolower($m[0]), 'juta') || str_contains(strtolower($m[0]), 'jt')) ? 1000000 : 1000;
            if ($val < 1000) {
                $budgetMax = (int) ($val * $multiplier);
            } else {
                $budgetMax = (int) $val;
            }
        }
        // Pola: "X ribu" standalone (angka diikuti ribu/rb)
        elseif (preg_match('/\b([\d,.]+)\s*(?:ribu|rb|k)\b/i', $msg, $m)) {
            $val = (float) str_replace([',', '.'], '', $m[1]);
            if ($val >= 5 && $val <= 9999) { // range wajar 5rb - 9.999rb
                $budgetMax = (int) ($val * 1000);
            }
        }

        return [
            'budget_min' => $budgetMin,
            'budget_max' => $budgetMax,
        ];
    }

    /**
     * Fallback cerdas pencocokan intent & entitas lokal berbasis data kamus dan gejala sistem.
     */
    public function localRuleBasedExtraction(string $message, array $context = []): array
    {
        $lowerMsg = strtolower(trim($message));

        // 1. Kamus Sinonim & Gejala OPT (Hama H01-H25 & Penyakit P01-P20)
        $optAliases = [
            // Hama (H01 - H25)
            'H01' => ['penggerek', 'sundep', 'beluk', 'penggerek batang', 'batang berlubang', 'batang bolong', 'pucuk mati', 'chilo', 'scirpophaga'],
            'H02' => ['wereng coklat', 'wereng cokelat', 'wereng batang coklat', 'wereng batang cokelat', 'wbc', 'hopperburn', 'nilaparvata'],
            'H03' => ['wereng hijau', 'nephotettix'],
            'H04' => ['wereng punggung putih', 'wpp', 'sogatella'],
            'H05' => ['walang sangit', 'sangit', 'pianggang', 'bau sangit', 'bulir hampa', 'bulir berbintik coklat', 'leptocorisa'],
            'H06' => ['hama putih palsu', 'putih palsu', 'pelipat daun', 'ulat gulung', 'daun menggulung', 'garis putih pada daun', 'cnaphalocrocis'],
            'H07' => ['keong mas', 'siput murbai', 'keong', 'pomacea', 'daun terpotong', 'padi terpotong'],
            'H08' => ['tikus', 'rattus', 'mencit', 'batang dipotong miring', 'lubang di pematang'],
            'H09' => ['burung', 'pipit', 'bondol', 'lonchura', 'bulir rontok'],
            'H10' => ['kepik coklat', 'eysarcoris'],
            'H11' => ['ulat daun', 'ulat daun padi'],
            'H12' => ['penggulung daun'],
            'H13' => ['ulat tentara', 'armyworm'],
            'H14' => ['kutu putih', 'mealybug'],
            'H15' => ['rayap', 'rayap tanah'],
            'H16' => ['kumbang daun', 'hispa', 'dicladispa'],
            'H17' => ['tungau', 'tungau padi'],
            'H18' => ['lalat bibit', 'atherigona', 'lalat persemaian'],
            'H19' => ['ganjur', 'lalat ganjur', 'orseolia', 'daun bawang', 'silver shoot', 'gall'],
            'H20' => ['ulat grayak', 'spodoptera', 'grayak', 'ulat malam'],
            'H21' => ['kepinding tanah', 'kepik hitam', 'scotinophara'],
            'H22' => ['kepik hijau', 'nezara', 'kepik malai'],
            'H23' => ['thrips', 'thrips padi', 'stenchaetothrips', 'keperakan'],
            'H24' => ['hama putih', 'caseworm', 'nymphula', 'kantung silinder'],
            'H25' => ['orong-orong', 'anjing tanah', 'gryllotalpa', 'orong'],
            // Penyakit (P01 - P20)
            'P01' => ['hawar daun bakteri', 'hdb', 'kresek', 'bakteri hawar', 'xanthomonas', 'daun mengering bergaris'],
            'P02' => ['blas', 'blast', 'potong leher', 'busuk leher', 'bercak ketupat', 'pyricularia'],
            'P03' => ['tungro', 'kerdil kuning', 'virus tungro', 'daun oranye', 'daun jingga'],
            'P04' => ['bercak coklat', 'helminthosporium', 'bercak daun', 'bintik coklat'],
            'P05' => ['busuk pelepah daun', 'sarocladium'],
            'P06' => ['kerdil kuning', 'rice yellow dwarf'],
            'P07' => ['kerdil rumput', 'grassy stunt', 'rgsv'],
            'P08' => ['kerdil hampa', 'ragged stunt', 'rrsv'],
            'P09' => ['hawar pelepah bergaris'],
            'P10' => ['bercak coklat bergaris'],
            'P11' => ['busuk pelepah bakteri', 'pseudomonas'],
            'P12' => ['jamur hitam malai'],
            'P13' => ['layu bakteri'],
            'P14' => ['hawar pelepah', 'hawar pelepah daun', 'rhizoctonia', 'rhizoctonia solani'],
            'P15' => ['busuk batang', 'busuk batang padi', 'sclerotium', 'sclerotium oryzae', 'stem rot'],
            'P16' => ['gosong palsu', 'false smut', 'ustilaginoidea', 'spora hijau'],
            'P17' => ['bercak daun sempit', 'cercospora', 'narrow brown', 'cercospora janseana'],
            'P18' => ['busuk bulir', 'busuk bulir bakteri', 'burkholderia', 'burkholderia glumae', 'grain rot'],
            'P19' => ['lekuk daun bakteri', 'bacterial leaf streak', 'bls', 'oryzicola'],
            'P20' => ['bakanae', 'fusarium', 'rebah kecambah', 'jangkung kurus']
        ];

        // 2. Deteksi Varietas
        $detectedVarietas = null;
        $varietasList = VarietasPadi::all(['id', 'kode_varietas', 'nama_varietas']);
        foreach ($varietasList as $v) {
            $vName   = strtolower($v->nama_varietas);
            $vCode   = strtolower($v->kode_varietas);
            $baseName = trim(explode(' ', $vName)[0] . ' ' . (explode(' ', $vName)[1] ?? ''));
            if (str_contains($lowerMsg, $vName) || str_contains($lowerMsg, $baseName) || str_contains($lowerMsg, $vCode)) {
                $detectedVarietas = $v->nama_varietas;
                break;
            }
        }

        // 3. Deteksi OPT
        $detectedOpt = null;
        $optsList    = Opt::all(['id', 'kode_opt', 'nama_opt']);

        foreach ($optsList as $opt) {
            if (str_contains($lowerMsg, strtolower($opt->nama_opt))) {
                $detectedOpt = $opt->nama_opt;
                break;
            }
        }

        if (!$detectedOpt) {
            foreach ($optAliases as $kode => $aliases) {
                foreach ($aliases as $alias) {
                    if (preg_match('/\b' . preg_quote($alias, '/') . '\b/i', $lowerMsg)) {
                        $matchedOpt = $optsList->firstWhere('kode_opt', $kode);
                        if ($matchedOpt) {
                            $detectedOpt = $matchedOpt->nama_opt;
                            break 2;
                        }
                    }
                }
            }
        }

        // 4. Deteksi Pestisida (pertama dan kedua untuk perbandingan)
        $detectedPestisida  = null;
        $detectedPestisida2 = null;
        $pestisidas = Alternatif::all(['id', 'kode_alternatif', 'nama_pestisida']);
        $foundCount = 0;
        foreach ($pestisidas as $p) {
            $pName     = strtolower($p->nama_pestisida);
            $basePName = strtolower(explode(' ', $p->nama_pestisida)[0]);
            if (str_contains($lowerMsg, $pName) || (strlen($basePName) >= 4 && str_contains($lowerMsg, $basePName))) {
                if ($foundCount === 0) {
                    $detectedPestisida = $p->nama_pestisida;
                    $foundCount++;
                } elseif ($foundCount === 1) {
                    $detectedPestisida2 = $p->nama_pestisida;
                    break;
                }
            }
        }

        // 5. Deteksi Bahan Aktif
        $detectedBahanAktif = null;
        $bahanAktifs = BahanAktif::all(['id', 'kode_bahan_aktif', 'nama_bahan_aktif']);
        foreach ($bahanAktifs as $ba) {
            if (str_contains($lowerMsg, strtolower($ba->nama_bahan_aktif))) {
                $detectedBahanAktif = $ba->nama_bahan_aktif;
                break;
            }
        }

        // 6. Deteksi Budget (Regex lokal)
        $budgetData = $this->extractBudgetFromMessage($message);

        // 7. Deteksi Preferensi Kriteria
        $detectedPreferensi = null;
        if (preg_match('/(murah|harga|biaya|hemat|ekonomis|terjangkau|termurah)/i', $lowerMsg)) {
            $detectedPreferensi = 'harga';
        } elseif (preg_match('/(efektif|ampuh|manjur|daya basmi|cepat mati|khasiat)/i', $lowerMsg)) {
            $detectedPreferensi = 'efektivitas';
        } elseif (preg_match('/(aman|selamat|tidak beracun|pengguna|petani)/i', $lowerMsg)) {
            $detectedPreferensi = 'keamanan';
        } elseif (preg_match('/(lingkungan|ekosistem|musuh alami|ramah lingkungan)/i', $lowerMsg)) {
            $detectedPreferensi = 'lingkungan';
        } elseif (preg_match('/(mudah dicari|tersedia|banyak di toko|kios|pasaran)/i', $lowerMsg)) {
            $detectedPreferensi = 'ketersediaan';
        } elseif (preg_match('/(mudah dipakai|aplikasi|semprot|larut|kemudahan)/i', $lowerMsg)) {
            $detectedPreferensi = 'kemudahan';
        }

        // 8. Klasifikasi Intent
        $intent = 'tidak_dikenali';

        if (preg_match('/(kenapa|mengapa|alasan|kok bisa|kenapa peringkat|kenapa direkomendasikan)/i', $lowerMsg)) {
            $intent = 'penjelasan_kenapa';
        } elseif ($detectedPestisida && $detectedPestisida2) {
            $intent = 'membandingkan_pestisida_spesifik';
        } elseif (preg_match('/(mana yang lebih|lebih bagus mana|bagusan mana|bandingkan|perbedaan antara)/i', $lowerMsg)) {
            $intent = 'perbandingan_pestisida';
        } elseif (preg_match('/(bagaimana cara hitung|cara kerja|metode|ahp|topsis|rumus|bobot kriteria)/i', $lowerMsg)) {
            $intent = 'penjelasan_metode';
        } elseif ($detectedPestisida && (str_contains($lowerMsg, 'bahan aktif') || str_contains($lowerMsg, 'kandungan') || str_contains($lowerMsg, 'apa itu') || str_contains($lowerMsg, 'dosis') || str_contains($lowerMsg, 'produsen') || str_contains($lowerMsg, 'harga'))) {
            $intent = 'informasi_pestisida';
        } elseif ($detectedBahanAktif) {
            $intent = 'informasi_bahan_aktif';
        } elseif ($detectedOpt && (str_contains($lowerMsg, 'apa itu') || str_contains($lowerMsg, 'gejala') || str_contains($lowerMsg, 'penjelasan') || str_contains($lowerMsg, 'tentang'))) {
            $intent = 'informasi_opt';
        } elseif ($detectedVarietas && (str_contains($lowerMsg, 'apa itu') || str_contains($lowerMsg, 'deskripsi') || str_contains($lowerMsg, 'karakteristik') || str_contains($lowerMsg, 'tahan apa'))) {
            $intent = 'informasi_varietas';
        } elseif ($budgetData['budget_max'] !== null && ($detectedOpt || !empty($context['opt']))) {
            // Ada budget dan ada OPT (dari pesan atau context) → intent harga
            $intent = 'mencari_berdasarkan_harga';
        } elseif ($detectedOpt || $detectedVarietas || preg_match('/(rekomendasi|pestisida|obat|racun|hama|penyakit|terserang|daun|batang|sundep|beluk|wereng|blas|kresek)/i', $lowerMsg)) {
            $intent = 'rekomendasi_pestisida';
        } elseif (preg_match('/(halo|hai|selamat|bantuan|bantu|fitur|siapa kamu|fungsi|cara pakai|assalamualaikum)/i', $lowerMsg)) {
            $intent = 'pertanyaan_umum';
        }

        return [
            'intent'          => $intent,
            'varietas'        => $detectedVarietas,
            'opt'             => $detectedOpt,
            'pestisida'       => $detectedPestisida,
            'pestisida_kedua' => $detectedPestisida2,
            'bahan_aktif'     => $detectedBahanAktif,
            'budget_min'      => $budgetData['budget_min'],
            'budget_max'      => $budgetData['budget_max'],
            'preferensi'      => $detectedPreferensi,
        ];
    }

    /**
     * Menyusun penjelasan naratif berbasis grounded data menggunakan AI API atau Local Template Generator.
     *
     * @param string $userMessage Pesan pengguna
     * @param array $groundedData Fakta terverifikasi dari database & kalkulasi SPK
     * @param array $chatHistory Riwayat chat sebelumnya
     * @return string Penjelasan naratif yang ramah dan terstruktur
     */
    public function generateGroundedResponse(string $userMessage, array $groundedData, array $chatHistory = []): string
    {
        // Jika API Key tersedia, gunakan AI untuk menyusun bahasa yang lebih kaya & luwes
        if (!empty($this->apiKey)) {
            try {
                $response = $this->callAiForExplanation($userMessage, $groundedData, $chatHistory);
                if (!empty($response)) {
                    return $response;
                }
            } catch (\Throwable $e) {
                Log::warning('AI API Explanation Error: ' . $e->getMessage() . '. Menggunakan fallback local response.');
            }
        }

        // Fallback format lokal (Zero-Hallucination Guaranteed)
        return $this->generateLocalFallbackResponse($groundedData, $userMessage);
    }

    /**
     * Memanggil AI untuk memformat teks penjelasan berdasarkan grounded data dan System Prompt.
     */
    protected function callAiForExplanation(string $userMessage, array $groundedData, array $chatHistory = []): ?string
    {
        $systemPrompt = self::SYSTEM_PROMPT_INSTRUCTIONS . "\n\n"
            . "FAKTA SISTEM DARI DATABASE & SPK (GROUNDED DATA):\n"
            . json_encode($groundedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n"
            . "TUGAS:\n"
            . "- Jawablah pesan pengguna dengan gaya bahasa yang ramah, natural, tidak kaku, dan mudah dipahami petani.\n"
            . "- Ikuti alur bertahap: jika varietas atau OPT belum ada di data, tanyakan informasi yang kurang tanpa memaksa.\n"
            . "- Gunakan HANYA fakta yang ada pada GROUNDED DATA. Dilarang mengarang produk, skor, harga, atau dosis.\n"
            . "- Bila ada ranking TOPSIS, jelaskan ranking teratas dan alternatifnya dengan format yang bersih dan rapi.\n"
            . "- Bila ada data harga di ranking, tampilkan harga tersebut dan sebutkan tanggal update jika tersedia.\n"
            . "- Bila intent adalah 'no_budget_match', beri tahu dengan ramah dan tawarkan untuk mencari tanpa batas harga.\n"
            . "- Bila ada dua pestisida (pestisida dan pestisida_kedua), bandingkan berdasarkan data yang tersedia.";

        if ($this->provider === 'openai') {
            $messages = [['role' => 'system', 'content' => $systemPrompt]];
            foreach (array_slice($chatHistory, -8) as $h) {
                $messages[] = ['role' => $h['role'] === 'user' ? 'user' : 'assistant', 'content' => $h['content']];
            }
            $messages[] = ['role' => 'user', 'content' => $userMessage];

            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type'  => 'application/json',
                ])
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model'       => $this->openaiModel,
                    'messages'    => $messages,
                    'temperature' => 0.3,
                ]);

            if ($response->successful()) {
                return trim($response->json('choices.0.message.content'));
            }
        } else {
            // Default: Google Gemini API
            // Bangun multipart contents dengan history percakapan
            $contents = [];
            foreach (array_slice($chatHistory, -8) as $h) {
                $contents[] = [
                    'role'  => $h['role'] === 'user' ? 'user' : 'model',
                    'parts' => [['text' => $h['content']]]
                ];
            }
            $contents[] = [
                'role'  => 'user',
                'parts' => [['text' => $systemPrompt . "\n\nPertanyaan Petani: " . $userMessage]]
            ];

            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->geminiModel}:generateContent?key={$this->apiKey}";
            $response = Http::timeout($this->timeout)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, [
                    'contents'         => $contents,
                    'generationConfig' => ['temperature' => 0.3]
                ]);

            if ($response->successful()) {
                return trim($response->json('candidates.0.content.parts.0.text'));
            }
        }

        return null;
    }

    /**
     * Format respons lokal terstruktur yang ramah, natural, dan interaktif sesuai panduan sistem.
     */
    public function generateLocalFallbackResponse(array $groundedData, ?string $userMessage = null): string
    {
        $intent = $groundedData['intent'] ?? 'tidak_dikenali';

        switch ($intent) {
            case 'rekomendasi_pestisida':
            case 'mencari_berdasarkan_harga':
                return $this->formatRecommendationResponse($groundedData);

            case 'no_budget_match':
                return $this->formatBudgetNoMatchResponse($groundedData);

            case 'penjelasan_kenapa':
                return $this->formatWhyExplanationResponse($groundedData);

            case 'perbandingan_pestisida':
                return $this->formatComparisonResponse($groundedData);

            case 'membandingkan_pestisida_spesifik':
                return $this->formatComparisonDetailResponse($groundedData);

            case 'penjelasan_metode':
                return $this->formatMethodExplanationResponse($groundedData);

            case 'informasi_varietas':
                return $this->formatVarietasInfoResponse($groundedData);

            case 'informasi_opt':
                return $this->formatOptInfoResponse($groundedData);

            case 'informasi_pestisida':
                return $this->formatPestisidaInfoResponse($groundedData);

            case 'informasi_bahan_aktif':
                return $this->formatBahanAktifInfoResponse($groundedData);

            case 'pertanyaan_umum':
                return "Halo! Saya adalah **AI Assistant Rekomendasi Pestisida Padi**.\n\n"
                    . "Saya siap membantu Anda menemukan rekomendasi pestisida yang tepat dan terukur berdasarkan data sistem pendukung keputusan (AHP & TOPSIS).\n\n"
                    . "Anda juga bisa menyebutkan **anggaran** yang Anda miliki, misalnya: *\"Budget saya 70 ribu\"* — saya akan menyesuaikan pilihan pestisida dengan anggaran tersebut.\n\n"
                    . "Boleh diceritakan, varietas padi apa yang sedang Anda tanam atau kendala hama/penyakit apa yang sedang terjadi di sawah?";

            case 'tidak_dikenali':
            default:
                return "Maaf, saya adalah **AI Assistant khusus SPK Rekomendasi Pestisida Tanaman Padi**.\n\n"
                    . "Saya dapat membantu Anda seputar identifikasi hama/penyakit padi, varietas padi, rekomendasi pestisida berdasarkan data resmi sistem, serta menyesuaikan pilihan dengan **anggaran** yang Anda miliki.\n\n"
                    . "Boleh beri tahu saya, varietas padi apa yang Anda tanam atau apa masalah yang sedang terlihat pada tanaman padi Anda?";
        }
    }

    /**
     * Format penjelasan rekomendasi pestisida interaktif & bertahap (AHP-TOPSIS).
     */
    protected function formatRecommendationResponse(array $data): string
    {
        $varietas  = $data['varietas']['nama_varietas'] ?? null;
        $opt       = $data['opt']['nama_opt'] ?? null;
        $rankings  = $data['rankings'] ?? [];
        $count     = count($rankings);
        $budgetMax = $data['budget_max'] ?? null;
        $budgetMin = $data['budget_min'] ?? null;

        if (!$varietas && !$opt) {
            return "Tentu, saya bantu identifikasi rekomendasi pestisida yang sesuai. Hama atau penyakit seperti apa yang Anda lihat pada tanaman padi? Jika sudah mengetahui namanya, Anda bisa langsung menyebutkannya (misalnya: *Wereng Batang Cokelat, Penggerek Batang, atau Blas*). Ceritakan juga varietas padi yang Anda tanam ya.";
        }

        if ($varietas && !$opt) {
            return "Baik, Anda menggunakan varietas **{$varietas}**. Sekarang masalah atau OPT (hama/penyakit) apa yang sedang menyerang tanaman padi Anda? Jika belum mengetahui namanya, Anda bisa menceritakan gejala yang terlihat pada tanaman.";
        }

        if (!$varietas && $opt) {
            return "Baik, berarti masalah yang Anda hadapi adalah **{$opt}**. Agar rekomendasinya lebih sesuai, varietas padi apa yang sedang Anda tanam?";
        }

        if ($count === 0) {
            return "Baik, saya catat. Anda menggunakan varietas **{$varietas}** dan menghadapi **{$opt}**.\n\n"
                . "Namun, saya belum menemukan pestisida yang terhubung dengan OPT tersebut pada data sistem saat ini. Sebaiknya periksa kembali pilihan OPT atau konsultasikan lebih lanjut dengan penyuluh pertanian / petugas POPT setempat.";
        }

        // Susun kalimat konteks budget
        $budgetInfo = '';
        if ($budgetMax && $budgetMin) {
            $budgetInfo = " dengan anggaran **Rp" . number_format($budgetMin, 0, ',', '.') . " – Rp" . number_format($budgetMax, 0, ',', '.') . "**";
        } elseif ($budgetMax) {
            $budgetInfo = " dengan anggaran maksimal **Rp" . number_format($budgetMax, 0, ',', '.') . "**";
        } elseif ($budgetMin) {
            $budgetInfo = " dengan anggaran minimal **Rp" . number_format($budgetMin, 0, ',', '.') . "**";
        }

        $top      = $rankings[0];
        $topScore = number_format((float) ($top['nilai'] ?? 0), 4, ',', '.');

        $output = "Berdasarkan hasil perhitungan sistem untuk varietas **{$varietas}** yang menghadapi **{$opt}**{$budgetInfo}, "
            . "produk **{$top['nama']}** berada di peringkat pertama dengan nilai preferensi **{$topScore}**.\n\n"
            . "Berikut hasil rekomendasinya:\n\n";

        for ($i = 0; $i < min(5, $count); $i++) {
            $alt      = $rankings[$i];
            $altScore = number_format((float) ($alt['nilai'] ?? 0), 4, ',', '.');
            $hargaStr = '';
            if (!empty($alt['harga'])) {
                $hargaStr = ' — **Rp' . number_format($alt['harga'], 0, ',', '.');
                if (!empty($alt['ukuran_kemasan']) && !empty($alt['satuan_kemasan'])) {
                    $hargaStr .= '** per ' . $alt['ukuran_kemasan'] . ' ' . $alt['satuan_kemasan'];
                } else {
                    $hargaStr .= '**';
                }
            } else {
                $hargaStr = ' — *harga belum tersedia*';
            }
            $output .= ($i + 1) . ". **{$alt['nama']}** — `{$altScore}`{$hargaStr}\n";
        }

        $output .= "\n**{$top['nama']}** menjadi rekomendasi utama karena memperoleh nilai preferensi tertinggi.\n\n";

        // Detail produk teratas
        if (!empty($top['bahan_aktif'])) {
            $output .= "- **Bahan Aktif:** {$top['bahan_aktif']}\n";
        }
        if (!empty($top['produsen'])) {
            $output .= "- **Produsen:** {$top['produsen']}\n";
        }
        $topDosis = !empty($top['dosis']) ? $top['dosis'] . ' (' . ($top['satuan'] ?? '') . ')' : 'Sesuai label kemasan';
        $output .= "- **Dosis Anjuran:** {$topDosis}\n";
        if (!empty($top['harga'])) {
            $output .= "- **Harga:** Rp" . number_format($top['harga'], 0, ',', '.');
            if (!empty($top['ukuran_kemasan']) && !empty($top['satuan_kemasan'])) {
                $output .= " per {$top['ukuran_kemasan']} {$top['satuan_kemasan']}";
                if (!empty($top['harga_per_satuan'])) {
                    $output .= " *(Rp" . number_format($top['harga_per_satuan'], 0, ',', '.') . " per {$top['satuan_kemasan']})*";
                }
            }
            if (!empty($top['tanggal_update_harga'])) {
                $output .= " *(data per {$top['tanggal_update_harga']})*";
            }
            $output .= "\n";
        } else {
            $output .= "- **Harga:** Belum tersedia di sistem\n";
        }

        $output .= "\n⚠️ *Catatan Keselamatan: Selalu ikuti petunjuk dosis resmi pada label kemasan dan gunakan Alat Pelindung Diri (APD) saat mengaplikasikan pestisida.*";

        return $output;
    }

    /**
     * Format respons ketika tidak ada produk yang sesuai budget.
     */
    protected function formatBudgetNoMatchResponse(array $data): string
    {
        $opt          = $data['opt']['nama_opt'] ?? 'OPT yang dimaksud';
        $budgetMax    = $data['budget_max'] ?? null;
        $budgetMin    = $data['budget_min'] ?? null;
        $totalTanpaFilter = $data['total_tanpa_filter'] ?? 0;

        $budgetStr = '';
        if ($budgetMax && $budgetMin) {
            $budgetStr = "Rp" . number_format($budgetMin, 0, ',', '.') . " – Rp" . number_format($budgetMax, 0, ',', '.');
        } elseif ($budgetMax) {
            $budgetStr = "Rp" . number_format($budgetMax, 0, ',', '.');
        } elseif ($budgetMin) {
            $budgetStr = "di atas Rp" . number_format($budgetMin, 0, ',', '.');
        }

        $output = "Saya sudah mencari, namun **belum menemukan pestisida untuk {$opt} yang memiliki data harga dalam rentang anggaran {$budgetStr}** pada sistem.\n\n";

        if ($totalTanpaFilter > 0) {
            $output .= "Perlu diketahui, ada **{$totalTanpaFilter} produk** yang terdaftar untuk OPT ini di sistem — namun kemungkinan data harganya belum diisi oleh administrator, atau harganya di luar rentang yang Anda sebutkan.\n\n";
        }

        $output .= "Apakah Anda ingin saya **mencari alternatif tanpa batas harga** agar Anda dapat melihat semua pilihan yang tersedia di sistem?";

        return $output;
    }

    /**
     * Format penjelasan mengapa suatu produk menjadi peringkat pertama ("Kenapa?").
     */
    protected function formatWhyExplanationResponse(array $data): string
    {
        $rankings = $data['rankings'] ?? [];
        $topName  = $rankings[0]['nama'] ?? 'Produk rekomendasi utama';
        $topScore = isset($rankings[0]['nilai']) ? number_format((float) $rankings[0]['nilai'], 4, ',', '.') : 'tertinggi';

        return "**{$topName}** berada di peringkat pertama karena memperoleh nilai preferensi TOPSIS paling tinggi (`{$topScore}`) dibandingkan alternatif lain yang masuk dalam proses perankingan.\n\n"
            . "Nilai tersebut diperoleh dengan mempertimbangkan bobot kepentingan kriteria dari perhitungan AHP (seperti efektivitas pembasmian, harga, keamanan, dampak lingkungan, ketersediaan di pasar, dan kemudahan aplikasi) serta performa produk tersebut pada masing-masing kriteria.";
    }

    /**
     * Format perbandingan berdasarkan ranking TOPSIS (bukan nama spesifik).
     */
    protected function formatComparisonResponse(array $data): string
    {
        $rankings = $data['rankings'] ?? [];
        if (count($rankings) >= 2) {
            $a      = $rankings[0];
            $b      = $rankings[1];
            $scoreA = number_format((float) ($a['nilai'] ?? 0), 4, ',', '.');
            $scoreB = number_format((float) ($b['nilai'] ?? 0), 4, ',', '.');

            return "Jika mengacu pada hasil perhitungan TOPSIS di sistem, **{$a['nama']}** (skor preferensi: `{$scoreA}`) berada di atas **{$b['nama']}** (skor: `{$scoreB}`) karena memiliki nilai kedekatan yang lebih tinggi terhadap solusi ideal multikriteria.\n\n"
                . "Namun, pilihan akhir tetap dapat Anda sesuaikan dengan ketersediaan di kios pertanian terdekat dan kebutuhan kondisi lahan Anda.";
        }

        return "Jika mengacu pada hasil TOPSIS sistem, alternatif yang memiliki nilai preferensi lebih tinggi berada di peringkat atas karena memiliki kedekatan relatif terbaik dengan solusi ideal berdasarkan kriteria AHP. Namun pilihan akhir tetap dapat disesuaikan dengan kondisi dan kebutuhan Anda.";
    }

    /**
     * Format perbandingan dua pestisida SPESIFIK yang disebutkan pengguna (dari DB).
     */
    protected function formatComparisonDetailResponse(array $data): string
    {
        $p1 = $data['pestisida'] ?? null;
        $p2 = $data['pestisida_kedua'] ?? null;

        if (!$p1 || !$p2) {
            return "Maaf, saya perlu menemukan kedua produk yang ingin Anda bandingkan di database sistem. Pastikan nama produk yang Anda sebutkan terdaftar dalam data sistem.";
        }

        $formatHarga = function ($p) {
            if (empty($p['harga'])) return 'Belum tersedia';
            $str = 'Rp' . number_format($p['harga'], 0, ',', '.');
            if (!empty($p['ukuran_kemasan']) && !empty($p['satuan_kemasan'])) {
                $str .= ' per ' . $p['ukuran_kemasan'] . ' ' . $p['satuan_kemasan'];
            }
            if (!empty($p['tanggal_update_harga'])) {
                $str .= ' (per ' . $p['tanggal_update_harga'] . ')';
            }
            return $str;
        };

        $output = "Berikut perbandingan **{$p1['nama_pestisida']}** dan **{$p2['nama_pestisida']}** berdasarkan data sistem:\n\n";
        $output .= "| Aspek | {$p1['nama_pestisida']} | {$p2['nama_pestisida']} |\n";
        $output .= "|---|---|---|\n";
        $output .= "| **Jenis** | " . ($p1['jenis_pestisida'] ?? '-') . " | " . ($p2['jenis_pestisida'] ?? '-') . " |\n";
        $output .= "| **Bahan Aktif** | " . ($p1['bahan_aktif'] ?? '-') . " | " . ($p2['bahan_aktif'] ?? '-') . " |\n";
        $output .= "| **Produsen** | " . ($p1['produsen'] ?? '-') . " | " . ($p2['produsen'] ?? '-') . " |\n";
        $output .= "| **Dosis** | " . ($p1['dosis'] ?? '-') . " " . ($p1['satuan'] ?? '') . " | " . ($p2['dosis'] ?? '-') . " " . ($p2['satuan'] ?? '') . " |\n";
        $output .= "| **Harga** | " . $formatHarga($p1) . " | " . $formatHarga($p2) . " |\n";
        $output .= "| **Sasaran OPT** | " . (strlen($p1['sasaran_hama_penyakit'] ?? '') > 60 ? substr($p1['sasaran_hama_penyakit'], 0, 57) . '...' : ($p1['sasaran_hama_penyakit'] ?? '-')) . " | " . (strlen($p2['sasaran_hama_penyakit'] ?? '') > 60 ? substr($p2['sasaran_hama_penyakit'], 0, 57) . '...' : ($p2['sasaran_hama_penyakit'] ?? '-')) . " |\n";
        $output .= "\n*Data perbandingan di atas bersumber dari database sistem. ";
        $output .= "Untuk mendapatkan ranking berdasarkan bobot kriteria AHP-TOPSIS, sebutkan varietas padi dan OPT yang sedang Anda hadapi.*";

        return $output;
    }

    /**
     * Format penjelasan metodologi AHP dan TOPSIS.
     */
    protected function formatMethodExplanationResponse(array $data): string
    {
        return "Sistem pendukung keputusan ini menggunakan dua metode ilmiah yang saling melengkapi:\n\n"
            . "1. **AHP (Analytical Hierarchy Process)**: Digunakan untuk menentukan bobot kepentingan 6 kriteria utama, yaitu **Harga**, **Efektivitas**, **Keamanan**, **Dampak Lingkungan**, **Ketersediaan**, dan **Kemudahan**.\n"
            . "2. **TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)**: Digunakan untuk melakukan perankingan pestisida dengan menghitung jarak kedekatan alternatif terhadap solusi ideal positif dan negatif.\n\n"
            . "Dengan kombinasi ini, rekomendasi yang dihasilkan bersifat objektif, terukur, dan berbasis data sistem.";
    }

    /**
     * Format informasi varietas padi.
     */
    protected function formatVarietasInfoResponse(array $data): string
    {
        $v = $data['varietas'];
        if (!$v) {
            return "Maaf, data varietas padi tersebut belum terdaftar dalam database sistem.";
        }

        $output = "🌾 **Informasi Varietas Padi:**\n"
            . "- **Nama Varietas:** {$v['nama_varietas']} ({$v['kode_varietas']})\n"
            . "- **Deskripsi / Karakteristik:** " . ($v['keterangan'] ?? 'Tidak ada catatan khusus.') . "\n\n";

        if (!empty($data['related_opts'])) {
            $output .= "🔍 **Catatan Kerentanan / Ketahanan OPT:**\n";
            foreach (array_slice($data['related_opts'], 0, 10) as $ro) {
                $status = ucfirst($ro['status'] ?? 'Dapat terserang');
                $output .= "- **{$ro['nama_opt']}**: *{$status}*" . (!empty($ro['keterangan']) ? " — " . $ro['keterangan'] : '') . "\n";
            }
            $output .= "\nVarietas ini sedang Anda tanam? Jika ada OPT yang menyerang, sebutkan agar saya bisa mencocokkan rekomendasi pestisidanya.";
        }

        return $output;
    }

    /**
     * Format informasi OPT (Hama/Penyakit).
     */
    protected function formatOptInfoResponse(array $data): string
    {
        $opt = $data['opt'];
        if (!$opt) {
            return "Maaf, data Organisme Pengganggu Tanaman (OPT) tersebut belum terdaftar dalam database sistem.";
        }

        $output = "🐛 **Informasi OPT (Organisme Pengganggu Tanaman):**\n"
            . "- **Nama OPT:** {$opt['nama_opt']} ({$opt['kode_opt']})\n"
            . "- **Jenis:** " . ($opt['jenis_opt'] ?? 'Hama/Penyakit') . "\n"
            . "- **Deskripsi & Gejala:** " . ($opt['deskripsi'] ?? 'Tidak ada catatan gejala.') . "\n\n";

        if (!empty($data['pesticide_count'])) {
            $output .= "Terdapat **{$data['pesticide_count']} produk pestisida** terdaftar di sistem untuk sasaran ini. Varietas padi apa yang sedang Anda tanam agar saya dapat memberikan hasil perangkingan terbaiknya?";
        }

        return $output;
    }

    /**
     * Format informasi pestisida (termasuk harga jika tersedia).
     */
    protected function formatPestisidaInfoResponse(array $data): string
    {
        $p = $data['pestisida'];
        if (!$p) {
            return "Maaf, data produk pestisida tersebut belum terdaftar dalam database sistem.";
        }

        $hargaStr = 'Belum tersedia di sistem';
        if (!empty($p['harga'])) {
            $hargaStr = 'Rp' . number_format($p['harga'], 0, ',', '.');
            if (!empty($p['ukuran_kemasan']) && !empty($p['satuan_kemasan'])) {
                $hargaStr .= ' per ' . $p['ukuran_kemasan'] . ' ' . $p['satuan_kemasan'];
                if (!empty($p['harga_per_satuan'])) {
                    $hargaStr .= ' (Rp' . number_format($p['harga_per_satuan'], 0, ',', '.') . ' per ' . $p['satuan_kemasan'] . ')';
                }
            }
            if (!empty($p['tanggal_update_harga'])) {
                $hargaStr .= ' — *terakhir diperbarui ' . $p['tanggal_update_harga'] . '*';
            }
        }

        return "🧪 **Informasi Produk Pestisida:**\n"
            . "- **Nama Produk:** {$p['nama_pestisida']} ({$p['kode_alternatif']})\n"
            . "- **Jenis:** " . ($p['jenis_pestisida'] ?? 'Pestisida') . "\n"
            . "- **Bahan Aktif:** " . ($p['bahan_aktif'] ?? '-') . "\n"
            . "- **Sasaran OPT:** " . ($p['sasaran_hama_penyakit'] ?? '-') . "\n"
            . "- **Produsen:** " . ($p['produsen'] ?? '-') . "\n"
            . "- **Dosis Anjuran:** " . ($p['dosis'] ?? '-') . " " . ($p['satuan'] ?? '') . "\n"
            . "- **Harga:** {$hargaStr}\n"
            . "- **Keterangan:** " . ($p['keterangan'] ?? '-') . "\n\n"
            . "⚠️ *Selalu ikuti petunjuk resmi pada kemasan dan gunakan perlengkapan keselamatan saat aplikasi.*";
    }

    /**
     * Format informasi bahan aktif.
     */
    protected function formatBahanAktifInfoResponse(array $data): string
    {
        $ba = $data['bahan_aktif'];
        if (!$ba) {
            return "Maaf, data bahan aktif tersebut belum terdaftar dalam database sistem.";
        }

        return "🔬 **Informasi Bahan Aktif:**\n"
            . "- **Nama Bahan Aktif:** {$ba['nama_bahan_aktif']} ({$ba['kode_bahan_aktif']})\n"
            . "- **Keterangan / Mekanisme Kerja:** " . ($ba['keterangan'] ?? 'Tidak ada catatan.');
    }
}
