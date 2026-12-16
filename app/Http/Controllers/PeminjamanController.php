<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PeminjamanController extends Controller
{
public function innerJson()
{
    $data = DB::table('peminjaman')
        ->join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
        ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
        ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
        ->get();

    return response()->json($data);
}

public function leftJson()
{
    $data = DB::table('anggota')
        ->leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
        ->leftJoin('buku', 'buku.id', '=', 'peminjaman.buku_id')
        ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
        ->get();

    return response()->json($data);
}

public function rightJson()
{
    $data = DB::table('peminjaman')
        ->rightJoin('buku', 'buku.id', '=', 'peminjaman.buku_id')
        ->leftJoin('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
        ->select('buku.judul', 'anggota.nama', 'peminjaman.tanggal_pinjam')
        ->get();

    return response()->json($data);
}

public function aktifJson()
{
    $data = DB::table('peminjaman')
        ->join('anggota', 'anggota.id', '=', 'peminjaman.anggota_id')
        ->join('buku', 'buku.id', '=', 'peminjaman.buku_id')
        ->whereNull('peminjaman.tanggal_kembali')
        ->select('anggota.nama', 'buku.judul', 'peminjaman.tanggal_pinjam')
        ->get();

    return response()->json($data);
}

public function jumlahJson()
{
    $data = DB::table('anggota')
        ->leftJoin('peminjaman', 'anggota.id', '=', 'peminjaman.anggota_id')
        ->select('anggota.id', 'anggota.nama', DB::raw('COUNT(peminjaman.id) as jumlah_pinjam'))
        ->groupBy('anggota.id', 'anggota.nama')
        ->get();

    return response()->json($data);
}
}