<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    // Menampilkan semua data jurusan
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    // Menampilkan form tambah jurusan
    public function create()
    {
        return view('jurusan.create');
    }

    // Menyimpan data jurusan
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:jurusans,code',
            'nama' => 'required|string|max:100',
            'jenjang' => ['required', Rule::in(['S1', 'S2', 'S3'])],
            'akreditasi' => ['required', Rule::in(['Unggul', 'Terakreditasi'])],
            'keterangan' => 'nullable|string',
        ]);

        Jurusan::create([
            'code' => $request->code,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    // Menampilkan form edit jurusan
    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    // Memperbarui data jurusan
    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jurusans', 'code')->ignore($jurusan->id),
            ],
            'nama' => 'required|string|max:100',
            'jenjang' => ['required', Rule::in(['S1', 'S2', 'S3'])],
            'akreditasi' => ['required', Rule::in(['Unggul', 'Terakreditasi'])],
            'keterangan' => 'nullable|string',
        ]);

        $jurusan->update([
            'code' => $request->code,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
