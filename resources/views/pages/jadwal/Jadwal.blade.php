@extends('layouts.app')

@section('content')
<div class="table-card-custom">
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
              <th>Jadwal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <!-- Table Body -->
          <tbody class="table-border-bottom-0">
            @forelse (range(1, 5) as $jadwal)
              <tr>
                <td>{{ $jadwal }}</td>
                <td>Paskah</td>
                <td>
                    <!--Edit Function Start-->
                    <a href="/jadwal/edit" class="btn btn-warning">Edit</a>
                    <!--Edit Function End-->
                    <!--Delete Function Start-->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" 
                    data-bs-target="#hapusModalJadwal">Hapus</button>
                    <!--Delete Function End-->
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center">No data available</td>
              </tr>
            @endforelse
            <!-- Table Body End -->
             @include('components.modals.jadwal-hapus')
          </tbody>
        </table>
      </div>
</div>
@endsection
