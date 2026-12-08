@extends('layouts.app')

@section('content')
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Menu / Jadwal /</span> Edit</h4>

    <div class="row">
        <div class="col-xl">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Edit Jadwal</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('/jadwal/edit/' . $jadwal->getKey()) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="jadwal">Nama Jadwal</label>
                            <input type="text" class="form-control" id="jadwal" name="jadwal"
                                placeholder="Masukan Nama Jadwal"
                                value="{{ old('jadwal', $jadwal->jadwal) }}">
                            @error('jadwal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="/jadwal" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection