@extends('layouts.admin')
 
@section('content')
  @if (session('success'))
  @endif
 
  <div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.jenis-kendaraan.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Jenis Kendaraan
    </a>
  </div>
 
  <div class="card">
    <div class="card-body">
    <div class="table-responsive">
      <table class="table-custom">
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
@endsection
