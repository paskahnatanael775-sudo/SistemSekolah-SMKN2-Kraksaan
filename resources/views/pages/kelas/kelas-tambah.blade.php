@extends('layouts.app')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu /</span>Jurusan/</span>Tambah</h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tambah Kelas</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label" for="nama_kelas">Nama Kelas</label>
                            <input type="text" class="form-control" id="nama_kelas" placeholder="Masukan Nama Kelas">
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/kelas" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection