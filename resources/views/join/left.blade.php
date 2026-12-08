
@extends('layouts.app')

@section('title', 'Left Join')

@section('content')
    <h2>Data Anggota - Left Join</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Anggota</th>
            <th>Tanggal Pinjam</th>
        </tr>

        @foreach ($data as $row)
            <tr>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->tanggal_pinjam ?? 'Belum meminjam' }}</td>
            </tr>
        @endforeach
    </table>
@endsection
