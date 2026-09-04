<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CriteriaAndPesticideSeeder;
use Database\Seeders\VarietasOptSeeder;
use App\Models\VarietasPadi;
use App\Models\Opt;
use App\Models\Alternatif;
use App\Services\RecommendationService;
use App\Services\AiAssistantService;

class AiAssistantBudgetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            AdminSeeder::class,
            CriteriaAndPesticideSeeder::class,
            VarietasOptSeeder::class,
        ]);
    }

    public function test_budget_extraction_from_various_natural_language_formats(): void
    {
        $service = app(AiAssistantService::class);

        $testCases = [
            'Saya punya budget 50 ribu' => ['min' => null, 'max' => 50000],
            'Saya punya uang 70rb untuk beli obat' => ['min' => null, 'max' => 70000],
            'Harga maksimal 75 ribu' => ['min' => null, 'max' => 75000],
            'Antara 50 sampai 100 ribu' => ['min' => 50000, 'max' => 100000],
            'Minimal 30 ribu' => ['min' => 30000, 'max' => null],
            'Jangan lebih dari 80 ribu ya' => ['min' => null, 'max' => 80000],
            'Budget sekitar 60 ribu' => ['min' => null, 'max' => 60000],
        ];

        foreach ($testCases as $phrase => $expected) {
            $extracted = $service->extractBudgetFromMessage($phrase);
            $this->assertEquals($expected['min'], $extracted['budget_min'], "Failed min for: {$phrase}");
            $this->assertEquals($expected['max'], $extracted['budget_max'], "Failed max for: {$phrase}");
        }
    }

    public function test_recommendation_service_pre_topsis_budget_filter(): void
    {
        $recService = app(RecommendationService::class);
        $v = VarietasPadi::first();
        $opt = Opt::where('kode_opt', 'H02')->first(); // Wereng Batang Coklat

        $resAll = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id);
        $this->assertEquals('success', $resAll['status']);
        $this->assertNotEmpty($resAll['rankings']);

        $resFiltered = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id, null, 70000);
        $this->assertEquals('success', $resFiltered['status']);
        $this->assertLessThanOrEqual(count($resAll['rankings']), count($resFiltered['rankings']));

        // Pastikan setiap ranking dalam hasil filter memiliki harga <= 70000
        foreach ($resFiltered['rankings'] as $rank) {
            $alt = Alternatif::find($rank['id']);
            $this->assertNotNull($alt->harga);
            $this->assertLessThanOrEqual(70000, $alt->harga);
        }
    }

    public function test_recommendation_service_returns_no_budget_match_when_budget_is_too_low(): void
    {
        $recService = app(RecommendationService::class);
        $v = VarietasPadi::first();
        $opt = Opt::where('kode_opt', 'H02')->first();

        $res = $recService->getObjectiveRecommendationWithBudget($v->id, $opt->id, null, 5000);
        $this->assertEquals('no_budget_match', $res['status']);
        $this->assertEmpty($res['rankings']);
    }

    public function test_ai_chat_endpoint_processes_budget_and_retains_context(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Saya menanam Inpari 32 terserang wereng coklat budget 70 ribu'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'extracted' => [
                    'budget_max' => 70000
                ]
            ]);

        $this->assertNotEmpty($response->json('reply'));
        $this->assertEquals(70000, session('ai_context.budget_max'));
    }

    public function test_ai_assistant_handles_two_product_comparison(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Bandingkan Virtako dengan Prevathon'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $reply = $response->json('reply');
        $this->assertStringContainsString('Virtako', $reply);
        $this->assertStringContainsString('Prevathon', $reply);
    }
}
