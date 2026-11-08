<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = Major::all();
        return view('pages.jurusan.jurusan', compact('jurusan'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.jurusan.jurusan-tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'nama_jurusan' => 'required',
        ]);

        Major::create([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect('/jurusan')->with
        ('success', 'Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Major $major)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Major $major)
    {
        return view('pages.jurusan.jurusan-edit', compact('major'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Major $major)
    {
        $request->validate([
            'nama_jurusan' => 'required',
        ]);

        $major->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect('/jurusan')->with('success', 'Data Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Major $major)
    {
        $major->delete();

        return redirect('/jurusan')->with('success', 'Data Berhasil Dihapus');
    }
}
