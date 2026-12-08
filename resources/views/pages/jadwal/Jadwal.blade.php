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
        <!-- Search bar -->
        <div class="table-search-box">
          <i class="bi bi-search table-search-icon"></i>
          <input type="text" class="table-search-input" placeholder="">
        </div>
        <!-- Action Add Button -->
          <div ckass="card-header d-flex justify-content-between align-items-center">
            <a href="/jadwal/tambah" class="btn btn-primary">Tambah Jadwal</a>
          </div>
      <!-- Action Add Button End--> 
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Jadwal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <!-- Table Body -->
          <tbody class="table-border-bottom-0">
            @forelse ($jadwal as $jadwal)
              <tr>
                <td>{{ $jadwal->id }}</td>
                <td>{{ $jadwal->jadwal }}</td>
                <td>
                    <!--Edit Function Start-->
                    <a href="/jadwal/edit/{{ $jadwal->id }}" class="btn btn-warning">Edit</a>
                    <!--Edit Function End-->
                    <!--Delete Function Start-->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" 
                    data-bs-target="#hapusModalJadwal{{ $jadwal->id }}">Hapus</button>
                    <!--Delete Function End-->
                </td>
              </tr>
            @include('components.modals.jadwal-hapus')
            @empty
              <tr>
                <td colspan="3" class="text-center">No data available</td>
              </tr>
            @endforelse
            <!-- Table Body End -->

          </tbody>
        </table>
      </div>
</div>
@endsection
