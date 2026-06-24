<?php

$file = "data/kriteria.json";

$data = json_decode(
    file_get_contents($file),
    true
);

?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="container mx-auto p-8">

<div class="bg-white p-6 rounded shadow">

<h1 class="text-3xl font-bold mb-5">
Data Kriteria
</h1>

<form action="simpan_kriteria.php" method="POST">

<div class="grid grid-cols-4 gap-3">

<input
name="kode"
placeholder="Kode"
class="border p-2 rounded">

<input
name="nama"
placeholder="Nama Kriteria"
class="border p-2 rounded">

<input
name="bobot"
type="number"
placeholder="Bobot"
class="border p-2 rounded">

<select
name="atribut"
class="border p-2 rounded">

<option>Benefit</option>
<option>Cost</option>

</select>

</div>

<button
class="bg-blue-600 text-white px-4 py-2 mt-3 rounded">
Tambah
</button>

</form>

<table class="w-full mt-5">

<thead class="bg-blue-600 text-white">

<tr>
<th class="p-2">Kode</th>
<th>Nama</th>
<th>Bobot</th>
<th>Atribut</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php foreach($data as $d): ?>

<tr class="border-b">

<td class="p-2"><?= $d['kode'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['bobot'] ?></td>
<td><?= $d['atribut'] ?></td>

<td>

<a
href="hapus_kriteria.php?kode=<?= $d['kode'] ?>"
class="bg-red-500 text-white px-3 py-1 rounded">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>