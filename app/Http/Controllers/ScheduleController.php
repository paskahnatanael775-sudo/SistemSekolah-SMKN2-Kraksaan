<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScheduleMigration as Jadwal;
class ScheduleController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::all();
        return view('pages.jadwal.jadwal', compact('jadwal'));
    }

    public function create(Request $request)
    {
        return view('pages.jadwal.jadwal-tambah');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('pages.jadwal.jadwal-edit', compact('jadwal'));
    }

    public function store(Request $request)
    {
        request()->validate([
            'jadwal' => 'required',
        ]);

        Jadwal::create([
            'jadwal' => $request->jadwal,
        ]);

        return redirect('/jadwal')->with
        ('success', "Data Berhasil Ditambahkan");
    }
    //
    public function destroy(Jadwal $jadwal)
    {

        $jadwal->delete();
        return redirect('/jadwal')->with('success', "Data Berhasil Dihapus");
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        request()->validate([
            'jadwal' => 'required',
        ]);

        $jadwal->update([
            'jadwal' => $request->jadwal,
        ]);

        return redirect('/jadwal')->with
        ('success', "Data Berhasil Diubah");
    }
}
