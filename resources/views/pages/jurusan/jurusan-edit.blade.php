@extends('layouts.app')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu /</span>Jurusan/</span>Edit</h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Jurusan</h5>
                </div>
                <div class="card-body">
                    <form action="/jurusan/edit/{{ $major->id }}" method="POST">
                    @METHOD('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="nama_jurusan">Nama Jurusan</label>
                            <input type="text" 
                            class="form-control" 
                            id="nama_jurusan" 
                            name="nama_jurusan" 
                            value="{{ $major->nama_jurusan }}" placeholder="Masukan Nama Jurusan">
                        </div>
                        @error('nama_jurusan')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/jurusan" 
                            class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div> 
    </div>
@endsection