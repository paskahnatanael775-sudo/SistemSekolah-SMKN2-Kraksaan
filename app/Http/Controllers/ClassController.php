<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassMigration as Kelas;

class ClassController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();

        return view('pages.kelas.kelas', compact('kelas'));
    }

    public function create()
    {
        return view('pages.kelas.kelas-tambah');
    }

    public function edit(Kelas $kelas)
    {
        return view('pages.kelas.kelas-edit', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect('/kelas')->with(
            'success',
            'Data Berhasil Ditambahkan'
        );
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect('/kelas')->with(
            'success',
            'Data Berhasil Diubah'
        );
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect('/kelas')->with(
            'success',
            'Data Berhasil Dihapus'
        );
    }
}
