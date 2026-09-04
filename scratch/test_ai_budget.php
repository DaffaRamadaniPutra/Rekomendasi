<?php

require __DIR__ . '/../../../../laragon/www/spk-pestisida/vendor/autoload.php';
$app = require_once __DIR__ . '/../../../../laragon/www/spk-pestisida/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\AiAssistantService;
use App\Services\RecommendationService;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\Alternatif;

echo "=================== TEST AI ASSISTANT BUDGET & ENHANCEMENTS ===================\n\n";

$aiService = app(AiAssistantService::class);
$recService = app(RecommendationService::class);

// 1. Test Budget Extraction
echo "--- 1. TEST BUDGET EXTRACTION ---\n";
$testPhrases = [
    "Saya punya uang 50 ribu." => ['min' => null, 'max' => 50000],
    "Saya punya budget 100 ribu." => ['min' => null, 'max' => 100000],
    "Harga maksimal 75 ribu." => ['min' => null, 'max' => 75000],
    "Saya ingin pestisida antara 50 sampai 100 ribu." => ['min' => 50000, 'max' => 100000],
    "budget saya 70rb" => ['min' => null, 'max' => 70000],
    "minimal 30 ribu" => ['min' => 30000, 'max' => null],
    "Jangan lebih dari 80 ribu" => ['min' => null, 'max' => 80000],
    "sekitar 60 ribu saja" => ['min' => null, 'max' => 60000],
];

foreach ($testPhrases as $phrase => $expected) {
    $res = $aiService->extractBudgetFromMessage($phrase);
    $ok = ($res['budget_min'] === $expected['min'] && $res['budget_max'] === $expected['max']);
    echo ($ok ? "✅ PASS" : "❌ FAIL") . " : \"{$phrase}\" => Min: " . var_export($res['budget_min'], true) . ", Max: " . var_export($res['budget_max'], true) . "\n";
}

// 2. Test Recommendation with Budget
echo "\n--- 2. TEST RECOMMENDATION SERVICE WITH BUDGET ---\n";
$v = VarietasPadi::where('nama_varietas', 'LIKE', '%Inpari 32%')->first();
$opt = Opt::where('nama_opt', 'LIKE', '%Wereng Batang Coklat%')->first();

echo "Varietas: {$v->nama_varietas} (ID: {$v->id})\n";
echo "OPT: {$opt->nama_opt} (ID: {$opt->id})\n";

// Test Tanpa Budget
$resNoBudget = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id);
echo "Tanpa budget: Status {$resNoBudget['status']}, Total kandidat: " . count($resNoBudget['rankings']) . "\n";
echo "Top 1: {$resNoBudget['rankings'][0]['nama']} (Skor: {$resNoBudget['rankings'][0]['nilai']})\n";

// Test Budget Max 70.000
$resBudget70k = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id, null, 70000);
echo "\nBudget Max 70.000: Status {$resBudget70k['status']}, Total kandidat lolos: " . count($resBudget70k['rankings']) . " / {$resBudget70k['total_tanpa_filter']}\n";
foreach ($resBudget70k['rankings'] as $idx => $rank) {
    $altModel = Alternatif::find($rank['id']);
    echo "  " . ($idx + 1) . ". {$rank['nama']} — Skor: {$rank['nilai']} — Rp " . number_format($altModel->harga, 0, ',', '.') . " ({$altModel->ukuran_kemasan} {$altModel->satuan_kemasan})\n";
}

// Test Budget Max 10.000 (Terlalu rendah -> no_budget_match)
$resBudget10k = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id, null, 10000);
echo "\nBudget Max 10.000 (Tidak ada match): Status {$resBudget10k['status']} => Message: {$resBudget10k['message']}\n";

// 3. Test Full Grounded Narrative Generation
echo "\n--- 3. TEST FULL NARRATIVE GENERATION (FALLBACK) ---\n";
$groundedData = [
    'intent' => 'rekomendasi_pestisida',
    'varietas' => $v->toArray(),
    'opt' => $opt->toArray(),
    'rankings' => array_map(function($r) {
        $m = Alternatif::find($r['id']);
        $r['harga'] = $m->harga;
        $r['ukuran_kemasan'] = $m->ukuran_kemasan;
        $r['satuan_kemasan'] = $m->satuan_kemasan;
        $r['tanggal_update_harga'] = optional($m->tanggal_update_harga)->format('d F Y');
        $r['harga_per_satuan'] = round($m->harga / $m->ukuran_kemasan, 0);
        return $r;
    }, $resBudget70k['rankings']),
    'budget_max' => 70000,
];

$narrative = $aiService->generateLocalFallbackResponse($groundedData);
echo "Narrative Output:\n" . $narrative . "\n";

// 4. Test Comparison Output
echo "\n--- 4. TEST COMPARISON OF TWO PRODUCTS ---\n";
$p1 = Alternatif::where('nama_pestisida', 'LIKE', '%Virtako%')->first();
$p2 = Alternatif::where('nama_pestisida', 'LIKE', '%Prevathon%')->first();

$compData = [
    'intent' => 'membandingkan_pestisida_spesifik',
    'pestisida' => $p1->toArray(),
    'pestisida_kedua' => $p2->toArray(),
];
$compNarrative = $aiService->generateLocalFallbackResponse($compData);
echo "Comparison Output:\n" . $compNarrative . "\n";

echo "\n=================== ALL TESTS COMPLETED ===================\n";
