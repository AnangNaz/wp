<!DOCTYPE html>
<html>
<head>
    <title>SPK Weighted Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto mt-20 bg-white p-8 rounded shadow">

    <h1 class="text-2xl font-bold mb-5">
        Upload Data Excel
    </h1>

    <form action="proses.php" method="POST" enctype="multipart/form-data">

        <input
            type="file"
            name="file_excel"
            accept=".xlsx"
            required
            class="border p-2 w-full rounded"
        >

        <button
            type="submit"
            class="mt-4 bg-blue-600 text-white px-5 py-2 rounded"
        >
            Hitung Weighted Product
        </button>

    </form>

</div>

</body>
</html>