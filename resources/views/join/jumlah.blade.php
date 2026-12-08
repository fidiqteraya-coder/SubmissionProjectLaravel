@extends('layouts.app')

@section('title', 'Jumlah Peminjaman')

@section('content')
    <h2>Jumlah Peminjaman Setiap Anggota</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Anggota</th>
            <th>Jumlah Peminjaman</th>
        </tr>

        @foreach ($data as $row)
            <tr>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->peminjaman_count }}</td>
            </tr>
        @endforeach
    </table>
@endsection
