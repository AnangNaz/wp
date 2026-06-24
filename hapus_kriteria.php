<?php

$file = "data/kriteria.json";

$data = json_decode(
    file_get_contents($file),
    true
);

$kode = $_GET['kode'];

$data = array_filter(
    $data,
    fn($item) => $item['kode'] != $kode
);

file_put_contents(
    $file,
    json_encode(array_values($data), JSON_PRETTY_PRINT)
);

header("Location:kriteria.php");