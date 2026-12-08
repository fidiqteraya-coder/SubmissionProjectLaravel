@extends('layouts.app')

@section('title', 'Anggota Aktif')

@section('content')
    <h2>Anggota yang Pernah Meminjam</h2>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Nama Anggota</th>
        </tr>

        @foreach ($data as $row)
            <tr>
                <td>{{ $row->nama }}</td>
            </tr>
        @endforeach
    </table>
@endsection
