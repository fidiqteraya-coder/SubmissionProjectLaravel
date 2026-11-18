<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f6f9;
        }
        h2 { color: #333; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #2563eb;
            color: white;
        }
        a {
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 4px;
            color: white;
            background: #2563eb;
        }
        .tambah { background: #16a34a; }
        .detail { background: #2563eb; }
        .success {
            background: #dcfce7;
            padding: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <h2>Data Mata Kuliah</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <p>
        <a href="{{ route('matakuliah.create') }}"
           class="tambah">+ Tambah Mata Kuliah</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($matakuliahs as $index => $mk)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mk->kode_mk }}</td>
                    <td>{{ $mk->nama_mk }}</td>
                    <td>{{ $mk->sks }}</td>
                    <td>
                        <a class="detail"
                           href="{{ route('matakuliah.show', $mk->id) }}">
                           Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data mata kuliah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
