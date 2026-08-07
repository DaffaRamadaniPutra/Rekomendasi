<?php

namespace App\Services;

/**
 * Service untuk menangani perhitungan metode AHP (Analytical Hierarchy Process).
 * Menghasilkan bobot prioritas kriteria beserta uji konsistensinya (CI & CR).
 */
class AhpService
{
    /**
     * Tabel Random Index (RI) Saaty untuk n = 1 s/d 10.
     * Digunakan untuk menghitung Consistency Ratio (CR).
     */
    protected static array $randomIndices = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49
    ];

    /**
     * Menghitung bobot kriteria, CI, dan CR dari matriks perbandingan berpasangan.
     *
     * @param array $kriteriaIds Array ID kriteria
     * @param array $perbandingan Array 2 dimensi perbandingan berpasangan [id1][id2] => nilai
     * @return array Hasil kalkulasi bobot, matriks, CI, CR, dan status konsistensi
     */
    public function hitung(array $kriteriaIds, array $perbandingan): array
    {
        $n = count($kriteriaIds);
        if ($n === 0) {
            return [
                'weights' => [],
                'matrix' => [],
                'normalized_matrix' => [],
                'lambda_max' => 0,
                'ci' => 0,
                'cr' => 0,
                'is_consistent' => true
            ];
        }

        // Mapping ID kriteria ke index array 0..n-1
        $idToIdx = array_flip($kriteriaIds);

        // 1. Inisialisasi Matriks Perbandingan Berpasangan A (n x n)
        // Nilai diagonal selalu 1.0 (karena membandingkan kriteria dengan dirinya sendiri)
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            $matrix[$i] = array_fill(0, $n, 1.0);
        }

        // Mengisi nilai matriks berdasarkan input perbandingan dari formulir.
        // Jika kriteria 1 lebih penting dari kriteria 2, diisi dengan nilai input ($val).
        // Jika sebaliknya, diisi dengan kebalikan nilai input (1 / $val).
        foreach ($kriteriaIds as $i => $id1) {
            foreach ($kriteriaIds as $j => $id2) {
                if ($i < $j) {
                    $val = 1.0;
                    if (isset($perbandingan[$id1][$id2])) {
                        $val = (float) $perbandingan[$id1][$id2];
                    } elseif (isset($perbandingan[$id2][$id1]) && $perbandingan[$id2][$id1] > 0) {
                        $val = 1.0 / (float) $perbandingan[$id2][$id1];
                    }

                    // Mencegah nilai pembagian dengan nol
                    if ($val <= 0) {
                        $val = 1.0;
                    }

                    $matrix[$i][$j] = $val;
                    $matrix[$j][$i] = 1.0 / $val;
                }
            }
        }

        // 2. Menghitung Jumlah Nilai per Kolom Matriks
        $colSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // 3. Normalisasi Matriks & Menghitung Rata-rata Baris (Menghasilkan Bobot Prioritas W)
        $normalizedMatrix = [];
        $weights = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $normalizedMatrix[$i] = [];
            for ($j = 0; $j < $n; $j++) {
                // Membagi setiap elemen dengan jumlah kolomnya
                $normalizedMatrix[$i][$j] = $matrix[$i][$j] / ($colSums[$j] ?: 1.0);
            }
            // Rata-rata baris diperoleh dengan menjumlahkan baris dibagi n
            $weights[$i] = array_sum($normalizedMatrix[$i]) / $n;
        }

        // 4. Menghitung Lambda Max (λ max) untuk Mengukur Konsistensi
        // Perkalian matriks awal dengan bobot kriteria: Vector Y = A * W
        $y = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $y[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        $lambdaParts = [];
        for ($i = 0; $i < $n; $i++) {
            if ($weights[$i] > 0) {
                // Membagi hasil perkalian baris dengan bobot kriteria baris tersebut
                $lambdaParts[] = $y[$i] / $weights[$i];
            }
        }
        // Lambda Max adalah rata-rata dari seluruh pembagian di atas
        $lambdaMax = count($lambdaParts) > 0 ? (array_sum($lambdaParts) / count($lambdaParts)) : $n;

        // 5. Menghitung Consistency Index (CI) & Consistency Ratio (CR)
        $ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0.0;
        $ri = self::$randomIndices[$n] ?? 1.49;
        $cr = $ri > 0 ? ($ci / $ri) : 0.0;

        // Matriks dinyatakan konsisten jika nilai CR kurang dari 0.1 (10%)
        $isConsistent = $cr < 0.1;

        // Memetakan bobot kriteria kembali menggunakan ID kriteria sebagai key array
        $weightsMapped = [];
        foreach ($kriteriaIds as $i => $id) {
            $weightsMapped[$id] = $weights[$i];
        }

        return [
            'weights' => $weightsMapped,               // Bobot terpetak [kriteria_id => bobot]
            'weights_raw' => $weights,                // Bobot mentah [index => bobot]
            'matrix' => $matrix,                      // Matriks perbandingan awal (A)
            'col_sums' => $colSums,                   // Jumlah total kolom matriks A
            'normalized_matrix' => $normalizedMatrix, // Matriks hasil normalisasi (N)
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'cr' => $cr,
            'is_consistent' => $isConsistent
        ];
    }
}
