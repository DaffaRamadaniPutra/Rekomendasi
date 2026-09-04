<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CriteriaAndPesticideSeeder;
use Database\Seeders\VarietasOptSeeder;
use App\Models\User;
use App\Models\Opt;
use App\Models\VarietasPadi;
use App\Models\Alternatif;

class RecommendationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            AdminSeeder::class,
            CriteriaAndPesticideSeeder::class,
            VarietasOptSeeder::class
        ]);
    }

    /**
     * Test homepage dashboard loading.
     */
    public function test_dashboard_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Inpari 32 HDB');
    }

    /**
     * Test AJAX endpoint for fetching OPTs by variety.
     */
    public function test_api_opt_by_varietas_returns_json(): void
    {
        $varietas = VarietasPadi::first();
        $response = $this->getJson('/api/opt-by-varietas/' . $varietas->id);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'data'
        ]);
        $response->assertJson(['status' => 'success']);
    }

    /**
     * Test Objective Recommendation calculation.
     */
    public function test_objective_recommendation_calculation(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H01', 'OPT01'])->first(); // Penggerek Batang
        $response = $this->get('/rekomendasi-objektif?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id);
        $response->assertStatus(200);
        $response->assertSee('REKOMENDASI UTAMA');
    }

    /**
     * Test filtering only includes target OPT pesticides (not all 32 pesticides).
     */
    public function test_filtering_only_includes_target_opt_pesticides(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H08', 'OPT08'])->first(); // Tikus (hanya Rodentisida: Petrokum & Klerat)
        
        $response = $this->get('/rekomendasi-objektif?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id);
        $response->assertStatus(200);
        $response->assertSee('Petrokum');
        $response->assertSee('Klerat');
        // Pestisida untuk penyakit jamur seperti Filia/Score tidak boleh ada pada rekomendasi Tikus
        $response->assertDontSee('Filia 525 SE');
    }

    /**
     * Test AHP User Questionnaire page.
     */
    public function test_ahp_user_page_loads(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::first();
        $response = $this->get('/ahp-user?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id);
        $response->assertStatus(200);
        $response->assertSee('Kuesioner Perbandingan Kriteria');
    }

    /**
     * Test Subjective Recommendation submission and result calculation.
     */
    public function test_subjective_recommendation_submission(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H01', 'OPT01'])->first();

        // First visit AHP page to initialize session
        $this->get('/ahp-user?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id);

        $kriterias = \App\Models\Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $c = $kriterias->pluck('id')->toArray();

        $formData = [
            'nilai' => [
                $c[0] => [$c[1] => 1, $c[2] => 2, $c[3] => 2, $c[4] => 3, $c[5] => 3],
                $c[1] => [$c[2] => 2, $c[3] => 2, $c[4] => 3, $c[5] => 3],
                $c[2] => [$c[3] => 1, $c[4] => 2, $c[5] => 2],
                $c[3] => [$c[4] => 2, $c[5] => 2],
                $c[4] => [$c[5] => 1],
            ]
        ];

        $response = $this->withSession([
            'selected_varietas_id' => $varietas->id,
            'selected_opt_id' => $opt->id
        ])->post('/ahp-user', $formData);

        $response->assertRedirect(route('rekomendasi.subjektif'));

        $resultResponse = $this->get('/rekomendasi-subjektif');
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('REKOMENDASI UTAMA');
    }

    /**
     * Test Admin authentication protection for admin routes.
     */
    public function test_guest_cannot_access_admin_panel(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test alur Form CARA 1 dengan filter budget opsional pada dashboard dan rekomendasi objektif.
     */
    public function test_form_flow_with_optional_budget(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H02', 'OPT02'])->first(); // Wereng Batang Coklat

        // Dashboard dengan budget
        $dashboardRes = $this->get('/?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id . '&budget_max=70000');
        $dashboardRes->assertStatus(200);
        $dashboardRes->assertSee('Budget Maks');

        // Rekomendasi Objektif dengan budget
        $recomRes = $this->get('/rekomendasi-objektif?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id . '&budget_max=70000');
        $recomRes->assertStatus(200);
        $recomRes->assertSee('REKOMENDASI UTAMA');
        $recomRes->assertSee('Batas Anggaran');
    }

    /**
     * Test unduh PDF rekomendasi objektif dengan parameter budget.
     */
    public function test_objective_pdf_download_with_budget(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H01', 'OPT01'])->first();

        $response = $this->get('/rekomendasi-objektif/unduh-pdf?varietas_id=' . $varietas->id . '&opt_id=' . $opt->id . '&budget_max=80000');
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }

    /**
     * Test rekomendasi subjektif dengan filter budget.
     */
    public function test_subjective_recommendation_with_budget(): void
    {
        $varietas = VarietasPadi::first();
        $opt = Opt::whereIn('kode_opt', ['H01', 'OPT01'])->first();

        $kriterias = \App\Models\Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $c = $kriterias->pluck('id')->toArray();

        $formData = [
            'nilai' => [
                $c[0] => [$c[1] => 1, $c[2] => 2, $c[3] => 2, $c[4] => 3, $c[5] => 3],
                $c[1] => [$c[2] => 2, $c[3] => 2, $c[4] => 3, $c[5] => 3],
                $c[2] => [$c[3] => 1, $c[4] => 2, $c[5] => 2],
                $c[3] => [$c[4] => 2, $c[5] => 2],
                $c[4] => [$c[5] => 1],
            ]
        ];

        $this->withSession([
            'selected_varietas_id' => $varietas->id,
            'selected_opt_id' => $opt->id,
            'selected_budget_max' => 75000,
        ])->post('/ahp-user', $formData);

        $resultResponse = $this->get('/rekomendasi-subjektif');
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('REKOMENDASI UTAMA');
    }

    /**
     * Test Admin can access dashboard and CRUD menus.
     */
    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin');

        // Test Varietas CRUD
        $resVarietas = $this->actingAs($admin)->get('/varietas');
        $resVarietas->assertStatus(200);
        $resVarietas->assertSee('Inpari 32 HDB');

        // Test OPT CRUD
        $resOpt = $this->actingAs($admin)->get('/opt');
        $resOpt->assertStatus(200);
        $resOpt->assertSee('Penggerek Batang Padi');

        // Test Alternatif CRUD
        $resAlt = $this->actingAs($admin)->get('/alternatif');
        $resAlt->assertStatus(200);
        $resAlt->assertSee('Virtako 300 SC');
    }
}
