<?php

use App\Http\Controllers\MajorController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ClassController;
use Illuminate\Support\Facades\Route;

//startjurusan
Route::get('/', function () {
    return view('pages.jurusan.jurusan');
});

Route::get('/jurusan', [MajorController::class, 'index']);
Route::get('/jurusan/edit/{major}', [MajorController::class, 'edit']);
Route::put('/jurusan/edit/{major}', [MajorController::class, 'update']);
Route::get('/jurusan/tambah', [MajorController::class, 'create']);
Route::post('/jurusan', [MajorController::class, 'store']);
Route::delete('/jurusan/{major}', [MajorController::class, 'destroy']);

//endjurusan

//startjadwal

Route::get('/jadwal', function () {
    return view('pages.jadwal.jadwal');
});

Route::get('/jadwal', [ScheduleController::class, 'index']);
Route::get('/jadwal/tambah', [ScheduleController::class, 'create']);
Route::post('/jadwal', [ScheduleController::class, 'store']);
Route::get('/jadwal/edit/{schedule}', [ScheduleController::class, 'edit']);
Route::put('/jadwal/edit/{schedule}', [ScheduleController::class, 'update']);
Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy']);

// endjadwal

//kelas
Route::get('/kelas', function () {
    return view('pages.kelas.kelas');
});

Route::get('/kelas', [ClassController::class, 'index']);
Route::get('/kelas/tambah', [ClassController::class, 'create']);
Route::post('/kelas', [ClassController::class, 'store']);
Route::get('/kelas/edit/{class_migration}', [ClassController::class, 'edit']);
Route::put('/kelas/edit/{class_migration}', [ClassController::class, 'update']);
Route::delete('/kelas/{class_migration}', [ClassController::class, 'destroy']);
//endkelas

//guru
Route::get('/guru', function () {
    return view('pages.guru.Guru');
});

Route::get('/guru', [TeacherController::class, 'index']);
Route::get('/guru/tambah', [TeacherController::class, 'create']);
Route::post('/guru', [TeacherController::class, 'store']);
Route::get('/guru/edit/{teacher}', [TeacherController::class, 'edit']);
Route::put('/guru/edit/{teacher}', [TeacherController::class, 'update']);
Route::delete('/guru/{teacher}', [TeacherController::class, 'destroy']);
//endguru

//murid
Route::get('/murid', function () {
    return view('pages.murid.murid');
});

Route::get('/murid', [StudentController::class, 'index']);
Route::get('/murid/tambah', [StudentController::class, 'create']);
Route::post('/murid', [StudentController::class, 'store']);
Route::get('/murid/edit/{student}', [StudentController::class, 'edit']);
Route::put('/murid/edit/{student}', [StudentController::class, 'update']);
Route::delete('/murid/{student}', [StudentController::class, 'destroy']);
//endmurid