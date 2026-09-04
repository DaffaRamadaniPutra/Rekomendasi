<?php

namespace App\Services;

/**
 * Service untuk menangani perhitungan metode TOPSIS (Technique for Order Preference by Similarity to Ideal Solution).
 * Menghasilkan perangkingan alternatif berdasarkan jarak terdekat dari solusi ideal positif dan terjauh dari ideal negatif.
 */
class TopsisService
{
    /**
     * Jalankan perhitungan TOPSIS.
     *
     * @param array|\Illuminate\Support\Collection $alternatifs Koleksi/array alternatif yang sudah terfilter
     * @param array|\Illuminate\Support\Collection $kriterias Koleksi/array kriteria
     * @param array $nilaiAlternatif Matriks nilai performa alternatif [alt_id][krit_id] => nilai
     * @param array $bobotKriterias Array bobot prioritas kriteria [kriteria_id => bobot]
     * @return array Hasil rangking, matriks keputusan X, matriks normalisasi R, matriks terbobot V, solusi ideal, jarak, dan skor preferensi
     */
    public function hitung($alternatifs, $kriterias, array $nilaiAlternatif, array $bobotKriterias): array
    {
        $rankings = [];
        $matrixX = []; // Matriks Keputusan (X)
        $matrixR = []; // Matriks Keputusan Ternormalisasi (R)
        $matrixV = []; // Matriks Ternormalisasi Terbobot (V)
        $idealPositive = []; // Solusi Ideal Positif (A+)
        $idealNegative = []; // Solusi Ideal Negatif (A-)
        $distances = []; // Jarak Alternatif ke Solusi Ideal Positif/Negatif (D+ / D-)

        // Konversi collection ke array biasa jika diperlukan
        $alts = is_array($alternatifs) ? $alternatifs : $alternatifs->all();
        $krits = is_array($kriterias) ? $kriterias : $kriterias->all();

        if (count($alts) === 0 || count($krits) === 0) {
            return [
                'rankings' => [],
                'matrix_x' => [],
                'matrix_r' => [],
                'matrix_v' => [],
                'ideal_positive' => [],
                'ideal_negative' => [],
                'distances' => []
            ];
        }

        // 1. Membuat Matriks Keputusan (X)
        // Mengisi matriks keputusan dengan nilai alternatif terhadap setiap kriteria
        foreach ($alts as $alt) {
            $altId = $alt->id;
            $matrixX[$altId] = [];
            foreach ($krits as $krit) {
                $kritId = $krit->id;
                // Jika nilai performa belum diinput, diisi default dengan 0.0
                $matrixX[$altId][$kritId] = (float) ($nilaiAlternatif[$altId][$kritId] ?? 0.0);
            }
        }

        // 2. Normalisasi Matriks Keputusan (R)
        // Rumus R_ij = X_ij / sqrt(sum(X_ij^2))
        // Pertama, hitung nilai pembagi untuk masing-masing kriteria (akar dari jumlah kuadrat kolom)
        $dividers = [];
        foreach ($krits as $krit) {
            $kritId = $krit->id;
            $sumSq = 0.0;
            foreach ($alts as $alt) {
                $sumSq += pow($matrixX[$alt->id][$kritId], 2);
            }
            $dividers[$kritId] = sqrt($sumSq);
        }

        // Lakukan pembagian elemen matriks keputusan dengan pembaginya
        foreach ($alts as $alt) {
            $altId = $alt->id;
            $matrixR[$altId] = [];
            foreach ($krits as $krit) {
                $kritId = $krit->id;
                $divider = $dividers[$kritId];
                $matrixR[$altId][$kritId] = $divider > 0 ? $matrixX[$altId][$kritId] / $divider : 0.0;
            }
        }

        // 3. Menghitung Matriks Ternormalisasi Terbobot (V)
        // Rumus V_ij = R_ij * W_j (W_j = Bobot kriteria ke-j)
        foreach ($alts as $alt) {
            $altId = $alt->id;
            $matrixV[$altId] = [];
            foreach ($krits as $krit) {
                $kritId = $krit->id;
                $weight = (float) ($bobotKriterias[$kritId] ?? 0.0);
                $matrixV[$altId][$kritId] = $matrixR[$altId][$kritId] * $weight;
            }
        }

        // 4. Menentukan Solusi Ideal Positif (A+) & Solusi Ideal Negatif (A-)
        foreach ($krits as $krit) {
            $kritId = $krit->id;
            // Kumpulkan seluruh nilai kolom V untuk kriteria ini
            $colValues = [];
            foreach ($alts as $alt) {
                $colValues[] = $matrixV[$alt->id][$kritId];
            }

            // Tentukan nilai max/min berdasarkan atribut kriteria:
            // Atribut Benefit: Ideal Positif = Max, Ideal Negatif = Min
            // Atribut Cost: Ideal Positif = Min, Ideal Negatif = Max
            $atribut = strtolower($krit->atribut ?? $krit->jenis);

            if ($atribut === 'benefit') {
                $idealPositive[$kritId] = count($colValues) > 0 ? max($colValues) : 0.0;
                $idealNegative[$kritId] = count($colValues) > 0 ? min($colValues) : 0.0;
            } else { // cost
                $idealPositive[$kritId] = count($colValues) > 0 ? min($colValues) : 0.0;
                $idealNegative[$kritId] = count($colValues) > 0 ? max($colValues) : 0.0;
            }
        }

        // 5. Menghitung Jarak Solusi Ideal (D+ & D-) dan Nilai Preferensi (C)
        // D+ (Jarak ke ideal positif) = sqrt(sum((V_ij - A_j+)^2))
        // D- (Jarak ke ideal negatif) = sqrt(sum((V_ij - A_j-)^2))
        // Preferensi (C) = D- / (D+ + D-)
        foreach ($alts as $alt) {
            $altId = $alt->id;
            $dPlusSum = 0.0;
            $dMinSum = 0.0;

            foreach ($krits as $krit) {
                $kritId = $krit->id;
                $dPlusSum += pow($matrixV[$altId][$kritId] - $idealPositive[$kritId], 2);
                $dMinSum += pow($matrixV[$altId][$kritId] - $idealNegative[$kritId], 2);
            }

            $dPlus = sqrt($dPlusSum);
            $dMin = sqrt($dMinSum);
            $preferensi = ($dPlus + $dMin) > 0 ? $dMin / ($dPlus + $dMin) : 0.0;

            $distances[$altId] = [
                'd_plus' => $dPlus,
                'd_min' => $dMin
            ];

            // Memasukkan hasil perhitungan ke dalam array rangking
            $rankings[] = [
                'id' => $alt->id,
                'kode' => $alt->kode_alternatif,
                'nama' => $alt->nama_pestisida,
                'jenis_pestisida' => $alt->jenis_pestisida,
                'bahan_aktif' => $alt->bahan_aktif,
                'sasaran_hama_penyakit' => $alt->sasaran_hama_penyakit,
                'produsen' => $alt->produsen,
                'dosis' => $alt->dosis,
                'satuan' => $alt->satuan,
                'keterangan' => $alt->keterangan,
                'harga' => $alt->harga,
                'ukuran_kemasan' => $alt->ukuran_kemasan,
                'satuan_kemasan' => $alt->satuan_kemasan,
                'tanggal_update_harga' => $alt->tanggal_update_harga,
                'd_plus' => $dPlus,
                'd_min' => $dMin,
                'nilai' => $preferensi
            ];
        }

        // 6. Mengurutkan Alternatif Berdasarkan Skor Preferensi Tertinggi (Descending)
        usort($rankings, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        return [
            'rankings' => $rankings,
            'matrix_x' => $matrixX,
            'matrix_r' => $matrixR,
            'matrix_v' => $matrixV,
            'ideal_positive' => $idealPositive,
            'ideal_negative' => $idealNegative,
            'distances' => $distances
        ];
    }
}
