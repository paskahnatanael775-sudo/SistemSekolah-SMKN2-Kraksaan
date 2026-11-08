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
          <div class="card-header d-flex justify-content-between align-items-center">
            <a href="/jurusan/tambah" class="btn btn-primary">Tambah Jurusan</a>
          </div>
      <!-- Action Add Button End--> 
      </div>

      <!-- Responsive Table Wrapper -->
      <div class="table-responsive">
        <table class="table-custom">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama Jurusan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <!-- Table Body -->
          <tbody class="table-border-bottom-0">
            @forelse ($jurusan as $jurusan)
              <tr>
                <td>{{ $jurusan->id }}</td>
                <td>{{ $jurusan->nama_jurusan }}</td>
                <td>
                    <!--Edit Function Start-->
                    <a href="/jurusan/edit/{{ $jurusan->id }}" class="btn btn-warning">Edit</a>
                    <!--Edit Function End-->
                    <!--Delete Function Start-->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" 
                    data-bs-target="#hapusModalJurusan{{ $jurusan->id }}">Hapus</button>
                    <!--Delete Function End-->
                </td>
              </tr>
              @include('components.modals.jurusan-hapus')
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
