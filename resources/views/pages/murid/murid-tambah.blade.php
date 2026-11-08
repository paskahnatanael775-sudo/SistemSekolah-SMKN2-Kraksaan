@extends('layouts.app')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu /</span>Murid/</span>Tambah</h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tambah Murid</h5>
                </div>
                <div class="card-body">
                    <form action="/murid" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="nama_murid">Nama Murid</label>
                            <input type="text" class="form-control" 
                            id="nama_murid"
                            name="nama_murid"
                            value="{{ old('nama_murid') }}"
                            placeholder="Masukan Nama Murid" />
                            @error('nama_murid')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/murid" class="btn btn-primary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection