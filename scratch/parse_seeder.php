<?php

$file = file(__DIR__ . '/../database/seeders/CriteriaAndPesticideSeeder.php');

$startPesticides = false;
$startPrices = false;
$startMatrix = false;

$pesticidesCode = "";
$pricesCode = "";
$matrixCode = "";

foreach ($file as $line) {
    if (strpos($line, '$pesticides = [') !== false) {
        $startPesticides = true;
    }
    if ($startPesticides) {
        $pesticidesCode .= $line;
        if (trim($line) === '];') {
            $startPesticides = false;
        }
    }

    if (strpos($line, '$priceDataMap = [') !== false) {
        $startPrices = true;
    }
    if ($startPrices) {
        $pricesCode .= $line;
        if (trim($line) === '];') {
            $startPrices = false;
        }
    }

    if (strpos($line, '$matrixScores = [') !== false) {
        $startMatrix = true;
    }
    if ($startMatrix) {
        $matrixCode .= $line;
        if (trim($line) === '];') {
            $startMatrix = false;
        }
    }
}

$evalCode = '$c1 = "C1"; $c2 = "C2"; $c3 = "C3"; $c4 = "C4"; $c5 = "C5"; $c6 = "C6"; ' . "\n"
    . $pesticidesCode . "\n"
    . $pricesCode . "\n"
    . $matrixCode . "\n"
    . '$res = [];
    foreach ($pesticides as $p) {
        $code = $p["kode_alternatif"];
        $price = $priceDataMap[$code] ?? [];
        $scores = $matrixScores[$code] ?? [];
        $res[] = [
            "kode" => $code,
            "nama" => $p["nama_pestisida"],
            "jenis" => $p["jenis_pestisida"],
            "bahan_aktif" => $p["bahan_aktif"],
            "sasaran" => $p["sasaran_hama_penyakit"],
            "produsen" => $p["produsen"],
            "dosis" => $p["dosis"],
            "satuan" => $p["satuan"],
            "harga" => $price["harga"] ?? null,
            "ukuran" => ($price["ukuran_kemasan"] ?? "") . " " . ($price["satuan_kemasan"] ?? ""),
            "c1" => $scores["C1"] ?? null,
            "c2" => $scores["C2"] ?? null,
            "c3" => $scores["C3"] ?? null,
            "c4" => $scores["C4"] ?? null,
            "c5" => $scores["C5"] ?? null,
            "c6" => $scores["C6"] ?? null,
        ];
    }
    return $res;';

$result = eval($evalCode);
file_put_contents(__DIR__ . '/pesticide_summary.json', json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Successfully extracted " . count($result) . " pesticides.\n";
