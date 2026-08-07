<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\NilaiAlternatif;
use App\Models\PerbandinganKriteria;
use App\Models\BobotKriteria;
use App\Services\AhpService;

class CriteriaAndPesticideSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Kriteria (C1 s/d C6)
        $kriteriasData = [
            [
                'kode_kriteria' => 'C1',
                'nama_kriteria' => 'Harga',
                'atribut' => 'cost' // Cost (semakin murah semakin baik)
            ],
            [
                'kode_kriteria' => 'C2',
                'nama_kriteria' => 'Efektivitas Pengendalian Hama',
                'atribut' => 'benefit' // Benefit (semakin efektif semakin baik)
            ],
            [
                'kode_kriteria' => 'C3',
                'nama_kriteria' => 'Keamanan bagi Pengguna',
                'atribut' => 'benefit' // Benefit
            ],
            [
                'kode_kriteria' => 'C4',
                'nama_kriteria' => 'Dampak Lingkungan',
                'atribut' => 'benefit' // Benefit (semakin aman/rendah dampak lingkungan semakin baik)
            ],
            [
                'kode_kriteria' => 'C5',
                'nama_kriteria' => 'Ketersediaan Produk di Pasaran',
                'atribut' => 'benefit' // Benefit
            ],
            [
                'kode_kriteria' => 'C6',
                'nama_kriteria' => 'Kemudahan Aplikasi/Penggunaan',
                'atribut' => 'benefit' // Benefit
            ],
        ];

        $kriteriaModels = [];
        foreach ($kriteriasData as $kData) {
            $kriteriaModels[$kData['kode_kriteria']] = Kriteria::create($kData);
        }

        // Get created IDs
        $c1 = $kriteriaModels['C1']->id;
        $c2 = $kriteriaModels['C2']->id;
        $c3 = $kriteriaModels['C3']->id;
        $c4 = $kriteriaModels['C4']->id;
        $c5 = $kriteriaModels['C5']->id;
        $c6 = $kriteriaModels['C6']->id;

        // 2. Seed Perbandingan Kriteria Admin (Konsisten, CR < 0.1)
        // Nilai perbandingan berpasangan (hanya untuk i < j)
        $comparisons = [
            $c1 => [
                $c2 => 0.33333333333333, // C2 moderately more important than C1
                $c3 => 2.0,              // C1 slightly more important than C3
                $c4 => 3.0,              // C1 moderately more important than C4
                $c5 => 4.0,              // C1 more important than C5
                $c6 => 3.0               // C1 moderately more important than C6
            ],
            $c2 => [
                $c3 => 4.0,
                $c4 => 5.0,
                $c5 => 6.0,
                $c6 => 5.0
            ],
            $c3 => [
                $c4 => 2.0,
                $c5 => 3.0,
                $c6 => 2.0
            ],
            $c4 => [
                $c5 => 2.0,
                $c6 => 1.0
            ],
            $c5 => [
                $c6 => 0.5
            ]
        ];

        foreach ($comparisons as $k1Id => $list) {
            foreach ($list as $k2Id => $nilai) {
                PerbandinganKriteria::create([
                    'kriteria_1' => $k1Id,
                    'kriteria_2' => $k2Id,
                    'nilai' => $nilai
                ]);
            }
        }

        // 3. Hitung Bobot AHP menggunakan AhpService dan simpan ke bobot_kriterias
        $ahpService = new AhpService();
        $kriteriaIds = [$c1, $c2, $c3, $c4, $c5, $c6];

        // Format $perbandingan untuk AhpService
        $ahpResult = $ahpService->hitung($kriteriaIds, $comparisons);

        foreach ($ahpResult['weights'] as $kId => $weight) {
            BobotKriteria::create([
                'kriteria_id' => $kId,
                'bobot' => $weight
            ]);
        }

        // 4. Seed Alternatif Pestisida Padi
        $pesticides = [
            [
                'kode_alternatif' => 'A1',
                'nama_pestisida' => 'Virtako',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorantraniliprol 100 g/l + Tiametoksam 200 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang',
                'produsen' => 'Syngenta',
                'dosis' => '100-150 ml/ha',
                'satuan' => 'ml/l',
                'keterangan' => 'Sangat efektif mengendalikan sundep dan beluk pada padi sawah.'
            ],
            [
                'kode_alternatif' => 'A2',
                'nama_pestisida' => 'Prevathon',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Klorantraniliprol 50 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang',
                'produsen' => 'FMC',
                'dosis' => '225 ml/ha',
                'satuan' => 'ml/l',
                'keterangan' => 'Bekerja secara lambung dan sistemik, aman bagi musuh alami.'
            ],
            [
                'kode_alternatif' => 'A3',
                'nama_pestisida' => 'Regent 50SC',
                'jenis_pestisida' => 'Insektisida',
                'bahan_aktif' => 'Fipronil 50 g/l',
                'sasaran_hama_penyakit' => 'Penggerek Batang',
                'produsen' => 'BASF',
                'dosis' => '1-2 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Mengendalikan hama pelipat daun dan memicu pertumbuhan akar.'
            ],
            [
                'kode_alternatif' => 'A4',
                'nama_pestisida' => 'Filia 525SE',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Propikonazol 125 g/l + Trisiklazol 400 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun',
                'produsen' => 'Syngenta',
                'dosis' => '1 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Perlindungan ganda untuk pencegahan blas daun dan potong leher.'
            ],
            [
                'kode_alternatif' => 'A5',
                'nama_pestisida' => 'Score 250EC',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Difenokonazol 250 g/l',
                'sasaran_hama_penyakit' => 'Hawar Daun',
                'produsen' => 'Syngenta',
                'dosis' => '0.5-1 ml/l',
                'satuan' => 'ml/l',
                'keterangan' => 'Fungisida sistemik dengan zat pengatur tumbuh untuk pengisian bulir.'
            ],
            [
                'kode_alternatif' => 'A6',
                'nama_pestisida' => 'Bion M 1/48WP',
                'jenis_pestisida' => 'Fungisida',
                'bahan_aktif' => 'Asibenzolar-S-Metil 1% + Mankozeb 48%',
                'sasaran_hama_penyakit' => 'Hawar Daun',
                'produsen' => 'Syngenta',
                'dosis' => '1.25-2.5 g/l',
                'satuan' => 'g/l',
                'keterangan' => 'Fungisida sistemik dan kontak untuk mengendalikan penyakit akibat bakteri.'
            ],
        ];

        $alternatifModels = [];
        foreach ($pesticides as $pData) {
            $alternatifModels[$pData['kode_alternatif']] = Alternatif::create($pData);
        }

        // 5. Seed Nilai Alternatif (Keputusan Matrix) - Skala 1-5 (1: Buruk, 5: Sangat Baik)
        // Format: [kode_alt => [C1, C2, C3, C4, C5, C6]]
        $matrixScores = [
            'A1' => [$c1 => 2, $c2 => 5, $c3 => 4, $c4 => 3, $c5 => 5, $c6 => 4], // Virtako (Mahal, Sangat Efektif, Aman, Ketersediaan Tinggi)
            'A2' => [$c1 => 3, $c2 => 4, $c3 => 4, $c4 => 4, $c5 => 4, $c6 => 4], // Prevathon (Sedang, Efektif, Aman)
            'A3' => [$c1 => 4, $c2 => 3, $c3 => 3, $c4 => 2, $c5 => 5, $c6 => 4], // Regent (Murah, Cukup Efektif, Dampak Lingkungan Tinggi)
            'A4' => [$c1 => 3, $c2 => 4, $c3 => 4, $c4 => 3, $c5 => 4, $c6 => 4], // Filia (Sedang, Efektif)
            'A5' => [$c1 => 3, $c2 => 4, $c3 => 4, $c4 => 3, $c5 => 5, $c6 => 5], // Score (Sedang, Efektif, Mudah)
            'A6' => [$c1 => 2, $c2 => 4, $c3 => 3, $c4 => 3, $c5 => 3, $c6 => 4], // Nominee (Mahal, Efektif)
        ];

        foreach ($matrixScores as $altCode => $scores) {
            $altId = $alternatifModels[$altCode]->id;
            foreach ($scores as $kId => $scoreValue) {
                NilaiAlternatif::create([
                    'alternatif_id' => $altId,
                    'kriteria_id' => $kId,
                    'nilai' => $scoreValue
                ]);
            }
        }
    }
}
