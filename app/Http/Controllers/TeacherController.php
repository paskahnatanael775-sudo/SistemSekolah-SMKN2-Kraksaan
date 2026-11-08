<?php

namespace App\Http\Controllers;

use App\Models\TeacherMigration as Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $guru = Teacher::all();
        return view('pages.guru.guru', compact('guru'));
    }

    public function create()
    {
        return view('pages.guru.guru-tambah');
    }

    public function edit(Teacher $teacher)
    {
        return view('pages.guru.guru-edit', compact('teacher'));
    }

    public function store(Request $request)
    {
        request()->validate([
            'nama_guru' => 'required',
        ]);

        Teacher::create([
            'nama_guru' => $request->nama_guru,
        ]);

        return redirect('/guru')->with
        ('success', 'Data Berhasil Ditambahkan');
    }
    public function update(Request $request, Teacher $teacher)
    {
        request()->validate([
            'nama_guru' => 'required',
        ]);
        $teacher->update([
            'nama_guru' => $request->nama_guru,
        ]);
        return redirect('/guru')->with('success', 'Data Berhasil Diupdate');
    }
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect('/guru')->with('success', 'Data Berhasil Dihapus');
    }
}
