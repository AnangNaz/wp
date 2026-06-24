<?php

require_once 'lib/SimpleXLSX.php';

use Shuchkin\SimpleXLSX;

// ===============================
// CEK FILE UPLOAD
// ===============================
if (!isset($_FILES['file_excel']) || $_FILES['file_excel']['error'] != 0) {
    die("File Excel belum dipilih atau gagal diupload.");
}

// ===============================
// BACA KRITERIA JSON
// ===============================
$kriteriaFile = 'data/kriteria.json';

if (!file_exists($kriteriaFile)) {
    die("File kriteria.json tidak ditemukan.");
}

$kriteria = json_decode(file_get_contents($kriteriaFile), true);

if (empty($kriteria)) {
    die("Data kriteria kosong.");
}

// ===============================
// BACA FILE EXCEL
// ===============================
$file = $_FILES['file_excel']['tmp_name'];

if (!$xlsx = SimpleXLSX::parse($file)) {
    die(SimpleXLSX::parseError());
}

$dataExcel = $xlsx->rows();

if (count($dataExcel) < 2) {
    die("Data Excel kosong.");
}

// ===============================
// HEADER EXCEL
// ===============================
$header = array_map('trim', $dataExcel[0]);

// ===============================
// NORMALISASI BOBOT WP
// ===============================
$totalBobot = 0;

foreach ($kriteria as $k) {
    $totalBobot += (float)$k['bobot'];
}

$bobotWP = [];

foreach ($kriteria as $k) {

    $w = (float)$k['bobot'] / $totalBobot;

    if (strtolower($k['atribut']) == 'cost') {
        $w *= -1;
    }

    $bobotWP[$k['nama']] = $w;
}

// ===============================
// HITUNG NILAI S
// ===============================
$hasilS = [];

for ($i = 1; $i < count($dataExcel); $i++) {

    $row = $dataExcel[$i];

    if (empty($row[0])) {
        continue;
    }

    $alternatif = [];

    foreach ($header as $index => $kolom) {
        $alternatif[$kolom] = $row[$index] ?? 0;
    }

    $namaAlternatif = $alternatif['Nama'] ?? $alternatif['nama'] ?? $row[0];

    $S = 1;

    foreach ($bobotWP as $namaKriteria => $bobot) {

        if (!isset($alternatif[$namaKriteria])) {
            continue;
        }

        $nilai = (float)$alternatif[$namaKriteria];

        if ($nilai <= 0) {
            $nilai = 1;
        }

        $S *= pow($nilai, $bobot);
    }

    $hasilS[] = [
        'nama' => $namaAlternatif,
        'S' => $S
    ];
}

// ===============================
// TOTAL NILAI S
// ===============================
$totalS = array_sum(array_column($hasilS, 'S'));

if ($totalS == 0) {
    die("Perhitungan gagal. Total nilai S = 0");
}

// ===============================
// HITUNG NILAI V
// ===============================
$ranking = [];

foreach ($hasilS as $h) {

    $ranking[] = [
        'nama' => $h['nama'],
        'S'    => $h['S'],
        'V'    => $h['S'] / $totalS
    ];
}

// ===============================
// SORTING RANKING
// ===============================
usort($ranking, function ($a, $b) {
    return $b['V'] <=> $a['V'];
});

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hasil Weighted Product</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100">

<div class="container mx-auto p-8">

    <div class="bg-white shadow-lg rounded-lg p-6">

        <h1 class="text-3xl font-bold text-center mb-6">
            Hasil Perhitungan Weighted Product
        </h1>

        <div class="overflow-x-auto">

            <table class="min-w-full border border-gray-300">

                <thead class="bg-blue-600 text-white">

                    <tr>
                        <th class="p-3 border">Ranking</th>
                        <th class="p-3 border">Alternatif</th>
                        <th class="p-3 border">Nilai S</th>
                        <th class="p-3 border">Nilai V</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;
                foreach ($ranking as $r):
                ?>

                    <tr class="hover:bg-gray-50">

                        <td class="p-3 border text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="p-3 border">
                            <?= htmlspecialchars($r['nama']) ?>
                        </td>

                        <td class="p-3 border">
                            <?= number_format($r['S'], 8) ?>
                        </td>

                        <td class="p-3 border font-semibold">
                            <?= number_format($r['V'], 8) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <div class="mt-6 text-center">

            <a href="index.php"
               class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>