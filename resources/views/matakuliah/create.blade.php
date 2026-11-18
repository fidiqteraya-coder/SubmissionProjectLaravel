<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
        }
        .container {
            background: white;
            padding: 25px;
            max-width: 500px;
            border-radius: 8px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }
        button {
            background: #16a34a;
            color: white;
            padding: 10px 18px;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Mata Kuliah</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf

        <label>Kode Mata Kuliah</label>
        <input type="text" name="kode_mk"
               value="{{ old('kode_mk') }}">

        <label>Nama Mata Kuliah</label>
        <input type="text" name="nama_mk"
               value="{{ old('nama_mk') }}">

        <label>Jumlah SKS</label>
        <input type="number" name="sks"
               min="1" max="6"
               value="{{ old('sks') }}">

        <button type="submit">Simpan Data</button>

        <a href="{{ route('matakuliah.index') }}">Kembali</a>
    </form>

</div>

</body>
</html>
