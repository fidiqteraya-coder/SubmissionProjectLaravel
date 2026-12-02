
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jurusan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            margin-bottom: 15px;
        }

        textarea {
            resize: vertical;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 6px;
            cursor: pointer;
        }

        .kembali {
            margin-left: 10px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-top: -10px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <label>Kode Jurusan</label>
        <input type="text" name="code"
               value="{{ old('code') }}"
               placeholder="Masukkan kode jurusan">

        @error('code')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Nama Jurusan</label>
        <input type="text" name="nama"
               value="{{ old('nama') }}"
               placeholder="Masukkan nama jurusan">

        @error('nama')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Jenjang Pendidikan</label>
        <select name="jenjang">
            <option value="">-- Pilih Jenjang --</option>
            <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option>
            <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option>
            <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option>
        </select>

        @error('jenjang')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Akreditasi Jurusan</label>
        <select name="akreditasi">
            <option value="">-- Pilih Akreditasi --</option>
            <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option>
            <option value="Terakreditasi" {{ old('akreditasi') == 'Terakreditasi' ? 'selected' : '' }}>Terakreditasi</option>
        </select>

        @error('akreditasi')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Keterangan</label>
        <textarea name="keterangan" rows="4"
                  placeholder="Masukkan keterangan jurusan">{{ old('keterangan') }}</textarea>

        @error('keterangan')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Simpan Data</button>

        <a class="kembali" href="{{ route('jurusan.index') }}">Kembali</a>

    </form>

</div>

</body>
</html>
