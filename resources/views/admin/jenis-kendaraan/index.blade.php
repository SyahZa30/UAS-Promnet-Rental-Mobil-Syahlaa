@extends('layouts.admin')
 
@section('content')
  @if (session('success'))
  @endif
 
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="card border-0 shadow-sm text-white mt-3 mb-3" style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
            <div class="card-body p-4">
              <p class="text-uppercase small fw-semibold mb-1 opacity-75">Jenis Kendaraan</p>
              <h4 class="fw-bold mb-1">Manajemen Jenis Kendaraan</h4>
              <p class="mb-0 opacity-75">Kelola Jenis Kendaraan rental SEANDAINYA TRANS.</p>
            </div>
          </div> 
        </div>
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="card">
    <div class="card-body"> 
      <div class="table-responsive">
  <div class="d-flex justify-content-end mb-3">
    
    <a href="{{ route('admin.jenis-kendaraan.create') }}" class="btn-custom btn-custom-primary btn btn-primary mb-3">
      <i class="bi bi-plus-lg"></i> Tambah Jenis Kendaraan
    </a>
  </div>
      <table class="table-custom table table-bordered table-striped align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Jenis Kendaraan</th>
            <th>Jumlah Mobil</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($jenisKendaraan as $item)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td class="table-product-name">{{ $item->nama_jenis_kendaraan }}</td>
              <td>{{ $item->mobil_count }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.jenis-kendaraan.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.jenis-kendaraan.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Jenis kendaraan ini punya {{ $item->mobil_count }} mobil. Semua mobilnya ikut terhapus. Lanjutkan?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
</div>
</div>
</div>
@endsection
