<?php

$file = "data/kriteria.json";

$data = json_decode(
    file_get_contents($file),
    true
);

$data[] = [

    "kode" => $_POST['kode'],
    "nama" => $_POST['nama'],
    "bobot" => $_POST['bobot'],
    "atribut" => $_POST['atribut']

];

file_put_contents(
    $file,
    json_encode($data, JSON_PRETTY_PRINT)
);

header("Location:kriteria.php");