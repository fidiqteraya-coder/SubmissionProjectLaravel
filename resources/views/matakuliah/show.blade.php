<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mata Kuliah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
        }
        .container {
            background: white;
            padding: 25px;
            max-width: 550px;
            border-radius: 8px;
        }
        p { padding: 8px; border-bottom: 1px solid #ddd; }
        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Detail Mata Kuliah</h2>

    <p>
        <strong>Kode Mata Kuliah:</strong>
        {{ $matakuliah->kode_mk }}
    </p>

    <p>
        <strong>Nama Mata Kuliah:</strong>
        {{ $matakuliah->nama_mk }}
    </p>

    <p>
        <strong>Jumlah SKS:</strong>
        {{ $matakuliah->sks }}
    </p>

    <p>
        <strong>Tanggal Dibuat:</strong>
        {{ $matakuliah->created_at->format('d-m-Y H:i:s') }}
    </p>

    <p>
        <strong>Tanggal Diperbarui:</strong>
        {{ $matakuliah->updated_at->format('d-m-Y H:i:s') }}
    </p>

    <a href="{{ route('matakuliah.index') }}">Kembali</a>

</div>

</body>
</html>
