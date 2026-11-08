<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        return view('pages.kelas.kelas');
    }

    public function create()
    {
        return view('pages.kelas.kelas-tambah');
    }

    public function edit()
    {
        return view('pages.kelas.kelas-edit');
    }

    public function store(Request $request)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
