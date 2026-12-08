@extends('layouts.app')

@section('title', 'Eloquent Relationship')

@section('content')
    <h2>Data Peminjaman - Eloquent Relationship</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
        </tr>

        @foreach ($data as $row)
            <tr>
                <td>{{ $row->anggota->nama }}</td>
                <td>{{ $row->buku->judul }}</td>
                <td>{{ $row->tanggal_pinjam }}</td>
            </tr>
        @endforeach
    </table>
@endsection
