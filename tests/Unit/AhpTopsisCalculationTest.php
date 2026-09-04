<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\AhpService;
use App\Services\TopsisService;
use App\Models\Kriteria;

class AhpTopsisCalculationTest extends TestCase
{
    /**
     * Test AHP Service menghasilkan matriks konsisten (CR < 0.1) untuk input konsisten.
     */
    public function test_ahp_service_calculates_consistent_matrix(): void
    {
        $ahp = new AhpService();
        $kriteriaIds = [1, 2, 3];

        // Perbandingan konsisten 3 kriteria
        // K1 vs K2 = 2, K1 vs K3 = 4, K2 vs K3 = 2
        $perbandingan = [
            1 => [2 => 2.0, 3 => 4.0],
            2 => [3 => 2.0],
        ];

        $result = $ahp->hitung($kriteriaIds, $perbandingan);

        $this->assertArrayHasKey('weights', $result);
        $this->assertArrayHasKey('ci', $result);
        $this->assertArrayHasKey('cr', $result);
        $this->assertArrayHasKey('is_consistent', $result);
        $this->assertTrue($result['is_consistent'], 'Expected CR < 0.1 for consistent comparisons.');
        $this->assertLessThan(0.1, $result['cr']);

        // Bobot harus berjumlah mendekati 1.0
        $sumWeights = array_sum($result['weights']);
        $this->assertEqualsWithDelta(1.0, $sumWeights, 0.001);
    }

    /**
     * Test AHP Service mendeteksi inkonsistensi (CR >= 0.1) untuk input inkonsisten.
     */
    public function test_ahp_service_detects_inconsistent_matrix(): void
    {
        $ahp = new AhpService();
        $kriteriaIds = [1, 2, 3];

        // Perbandingan acak yang sangat bertentangan:
        // K1 > K2 (9), K2 > K3 (9), tapi K3 > K1 (9)
        $perbandingan = [
            1 => [2 => 9.0, 3 => 0.1111],
            2 => [3 => 9.0],
        ];

        $result = $ahp->hitung($kriteriaIds, $perbandingan);

        $this->assertFalse($result['is_consistent'], 'Expected CR >= 0.1 for highly inconsistent comparisons.');
        $this->assertGreaterThanOrEqual(0.1, $result['cr']);
    }

    /**
     * Test TOPSIS Service membedakan atribut Cost (C1: Harga) dan Benefit (C2: Efektivitas).
     */
    public function test_topsis_service_distinguishes_cost_and_benefit_criteria(): void
    {
        $topsis = new TopsisService();

        // 2 Kriteria tiruan
        $kritCost = (object) ['id' => 1, 'kode_kriteria' => 'C1', 'nama_kriteria' => 'Harga', 'atribut' => 'cost'];
        $kritBenefit = (object) ['id' => 2, 'kode_kriteria' => 'C2', 'nama_kriteria' => 'Efektivitas', 'atribut' => 'benefit'];
        $kriterias = [$kritCost, $kritBenefit];

        // 2 Alternatif
        // Alt 1: Harga Murah (skor cost rendah = 20), Efektivitas Tinggi (skor benefit tinggi = 90) -> Harusnya Unggul
        // Alt 2: Harga Mahal (skor cost tinggi = 80), Efektivitas Rendah (skor benefit rendah = 30) -> Harusnya Kalah
        $alt1 = (object) [
            'id' => 1,
            'kode_alternatif' => 'A1',
            'nama_pestisida' => 'Pestisida Unggul',
            'jenis_pestisida' => 'Insektisida',
            'bahan_aktif' => 'Bahan A',
            'sasaran_hama_penyakit' => 'Wereng',
            'produsen' => 'PT A',
            'dosis' => '1',
            'satuan' => 'ml',
            'keterangan' => '-',
            'harga' => 50000,
            'ukuran_kemasan' => 100,
            'satuan_kemasan' => 'ml',
            'tanggal_update_harga' => '2026-08-15',
        ];

        $alt2 = (object) [
            'id' => 2,
            'kode_alternatif' => 'A2',
            'nama_pestisida' => 'Pestisida Lemah',
            'jenis_pestisida' => 'Insektisida',
            'bahan_aktif' => 'Bahan B',
            'sasaran_hama_penyakit' => 'Wereng',
            'produsen' => 'PT B',
            'dosis' => '2',
            'satuan' => 'ml',
            'keterangan' => '-',
            'harga' => 120000,
            'ukuran_kemasan' => 100,
            'satuan_kemasan' => 'ml',
            'tanggal_update_harga' => '2026-08-15',
        ];

        $alternatifs = [$alt1, $alt2];

        $nilaiAlternatif = [
            1 => [1 => 20.0, 2 => 90.0],
            2 => [1 => 80.0, 2 => 30.0],
        ];

        $bobotKriterias = [
            1 => 0.5,
            2 => 0.5,
        ];

        $result = $topsis->hitung($alternatifs, $kriterias, $nilaiAlternatif, $bobotKriterias);

        $this->assertNotEmpty($result['rankings']);
        // Alt 1 harus menjadi peringkat pertama (skor preferensi C tertinggi)
        $this->assertEquals(1, $result['rankings'][0]['id']);
        $this->assertEquals(2, $result['rankings'][1]['id']);
        $this->assertGreaterThan($result['rankings'][1]['nilai'], $result['rankings'][0]['nilai']);
    }
}
