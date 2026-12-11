<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::with('dosen')->latest()->get();

        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create()
    {
        $dosen = Dosen::orderBy('nama')->get();

        return view('matakuliah.create', compact('dosen'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'max:25', 'unique:matakuliah,kode'],
            'nama' => ['required', 'max:100'],
            'sks' => ['required', 'integer', 'between:1,6'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
        ]);

        Matakuliah::create($data);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data matakuliah berhasil ditambahkan.');
    }

    public function edit(Matakuliah $matakuliah)
    {
        $dosen = Dosen::orderBy('nama')->get();

        return view('matakuliah.edit', compact('matakuliah', 'dosen'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'max:25',
                Rule::unique('matakuliah', 'kode')->ignore($matakuliah->id),
            ],
            'nama' => ['required', 'max:100'],
            'sks' => ['required', 'integer', 'between:1,6'],
            'dosen_id' => ['nullable', 'exists:dosen,id'],
        ]);

        $matakuliah->update($data);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data matakuliah berhasil diperbarui.');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data matakuliah berhasil dihapus.');
    }
}
