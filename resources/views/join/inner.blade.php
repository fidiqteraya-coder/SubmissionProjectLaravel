@extends('layouts.app')

@section('title', 'Inner Join')

@section('content')
    <h2>Data Peminjaman - Inner Join</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
        </tr>

        @foreach ($data as $row)
            <tr>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->judul }}</td>
                <td>{{ $row->tanggal_pinjam }}</td>
            </tr>
        @endforeach
    </table>
@endsection
