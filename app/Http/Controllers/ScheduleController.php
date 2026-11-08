<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        return view('pages.jadwal.jadwal');
    }

    public function create()
    {
        return view('pages.jadwal.jadwal-tambah');
    }

    public function edit()
    {
        return view('pages.jadwal.jadwal-edit');
    }

    public function store(Request $request)
    {
    
    }
    //
    public function destroy($id)
    {
        //
    }
}
