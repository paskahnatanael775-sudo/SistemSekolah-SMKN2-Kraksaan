
@extends('layouts.app')

@section('content')
<div class="table-card-custom">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header Controls -->
    <div class="table-header-control">
        <div class="table-search-box">
            <i class="bi bi-search table-search-icon"></i>
            <input type="text" class="table-search-input" placeholder="Cari kelas...">
        </div>

        <div class="card-header d-flex justify-content-between align-items-center">
            <a href="/kelas/tambah" class="btn btn-primary">Tambah Kelas</a>
        </div>
    </div>

    <!-- Responsive Table -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody class="table-border-bottom-0">
                @forelse ($kelas as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->nama_kelas }}</td>

                        <td>
                            <!-- Edit -->
                            <a href="/kelas/edit/{{ $item->getKey() }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <!-- Delete -->
                            <button type="button" class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#hapusModalKelas{{ $item->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>

                    @include('components.modals.kelas-hapus')
                @empty
                    <tr>
                        <td colspan="3" class="text-center">
                            No data available
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
