<?php

namespace App\Http\Controllers;

use App\Models\StudentMigration as Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $student = Student::all();
        return view('pages.murid.murid', compact('student'));
    }

    public function create()
    {
        return view('pages.murid.murid-tambah');
    }

    public function edit(Student $student)
    {
        return view('pages.murid.murid-edit', compact('student'));
    }

    public function store(Request $request)
    {
        request()->validate([
            'nama_murid' => 'required',
        ]);

        Student::create([
            'nama_murid' => $request->nama_murid,
        ]);

        return redirect('/murid')->with
        ('success', "Data Berhasil Ditambahkan");
    }

    public function update(Request $request, Student $student)
    {
        request()->validate([
            'nama_murid' => 'required',
        ]);

        $student->update([
            'nama_murid' => $request->nama_murid,
        ]);

        return redirect('/murid')->with
        ('success', "Data Berhasil Diubah");
    }
    public
    function destroy(Student $student)
        {
            $student->delete();
            return redirect('/murid')->with('success', "Data Berhasil Dihapus");
        }
}
