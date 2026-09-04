<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CriteriaAndPesticideSeeder;
use Database\Seeders\VarietasOptSeeder;
use App\Models\VarietasPadi;
use App\Models\Opt;

class AiAssistantTest extends TestCase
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

    /**
     * Test halaman AI Assistant dapat diakses publik.
     */
    public function test_ai_assistant_page_loads_successfully(): void
    {
        $response = $this->get('/ai-assistant');
        $response->assertStatus(200);
        $response->assertSee('AI Assistant Rekomendasi Pestisida');
        $response->assertSee('AI Assistant Rekomendasi Pestisida Padi');
    }

    /**
     * Test validasi pesan kosong pada endpoint chat.
     */
    public function test_chat_endpoint_validates_empty_message(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => ''
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure([
            'message',
            'errors' => ['message']
        ]);
    }

    /**
     * Test rekomendasi pestisida terintegrasi dengan AHP-TOPSIS saat user menyebut varietas dan OPT.
     */
    public function test_chat_recommends_pesticide_for_variety_and_opt(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Padi saya Inpari 32 terkena wereng batang coklat. Pestisida apa yang paling cocok?'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $response->assertJsonStructure([
            'status',
            'reply',
            'intent',
            'extracted' => ['varietas', 'opt'],
            'rankings'
        ]);

        $this->assertEquals('rekomendasi_pestisida', $response->json('intent'));
        $this->assertEquals('Inpari 32 HDB', $response->json('extracted.varietas'));
        $this->assertEquals('Wereng Batang Coklat', $response->json('extracted.opt'));
        $this->assertNotEmpty($response->json('rankings'));
        $this->assertStringContainsString('peringkat pertama', $response->json('reply'));
    }

    /**
     * Test alur bertahap: jika user hanya menyebut varietas, sistem meminta nama OPT.
     */
    public function test_chat_prompts_for_opt_when_only_variety_provided(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Saya menanam padi varietas Ciherang.'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertEquals('Ciherang', $response->json('extracted.varietas'));
        $this->assertStringContainsString('Ciherang', $response->json('reply'));
    }

    /**
     * Test alur bertahap: jika user hanya menyebut OPT, sistem meminta varietas padi.
     */
    public function test_chat_prompts_for_variety_when_only_opt_provided(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Sawah saya terserang Wereng Batang Coklat.'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertEquals('Wereng Batang Coklat', $response->json('extracted.opt'));
        $this->assertStringContainsString('varietas', $response->json('reply'));
    }

    /**
     * Test alur multi-turn: user menyebut varietas dulu, lalu pada pesan berikutnya menyebut OPT.
     */
    public function test_chat_handles_multi_turn_conversation_context(): void
    {
        // Turn 1: Varietas
        $this->postJson('/ai-assistant/chat', [
            'message' => 'Saya menanam varietas Ciherang'
        ]);

        // Turn 2: OPT (Wereng)
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Sekarang ada wereng coklat'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertEquals('Ciherang', $response->json('context.varietas'));
        $this->assertEquals('Wereng Batang Coklat', $response->json('context.opt'));
        $this->assertNotEmpty($response->json('rankings'));
    }

    /**
     * Test pertanyaan 'kenapa' mengapa produk menjadi peringkat 1.
     */
    public function test_chat_handles_why_explanation_intent(): void
    {
        // Pertama kali berikan varietas dan OPT
        $this->postJson('/ai-assistant/chat', [
            'message' => 'Inpari 32 wereng coklat'
        ]);

        // Tanya kenapa
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Kenapa produk ini berada di peringkat pertama?'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertStringContainsString('TOPSIS', $response->json('reply'));
        $this->assertStringContainsString('AHP', $response->json('reply'));
    }

    /**
     * Test pencarian informasi master data OPT.
     */
    public function test_chat_handles_opt_information_intent(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Apa itu penyakit Blas dan apa gejalanya?'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertEquals('Blas', $response->json('extracted.opt'));
    }

    /**
     * Test pencarian informasi produk pestisida.
     */
    public function test_chat_handles_pesticide_information_intent(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Apa bahan aktif dan kegunaan dari Virtako 300 SC?'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertStringContainsString('Virtako 300 SC', $response->json('reply'));
    }

    /**
     * Test penanganan pertanyaan di luar domain (Out-of-Domain).
     */
    public function test_chat_handles_out_of_domain_queries(): void
    {
        $response = $this->postJson('/ai-assistant/chat', [
            'message' => 'Bagaimana cara servis rem mobil yang blong?'
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
        $this->assertStringContainsString('khusus SPK Rekomendasi Pestisida Tanaman Padi', $response->json('reply'));
    }

    /**
     * Test reset percakapan membersihkan konteks sesi.
     */
    public function test_reset_conversation_clears_session(): void
    {
        // Beri input chat pertama
        $this->postJson('/ai-assistant/chat', [
            'message' => 'Inpari 32'
        ]);

        $this->assertTrue(session()->has('ai_context'));

        // Reset chat
        $response = $this->postJson('/ai-assistant/reset');
        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        $this->assertFalse(session()->has('ai_context'));
    }
}
