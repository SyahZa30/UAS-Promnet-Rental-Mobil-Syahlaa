@extends('layouts.admin')

@section('title', 'Data Mobil')
@section('subtitle', 'Kelola data mobil di sistem')
@section('content')


<main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="card border-0 shadow-sm text-white mt-3 mb-3" style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
            <div class="card-body p-4">
              <p class="text-uppercase small fw-semibold mb-1 opacity-75">Data</p>
              <h4 class="fw-bold mb-1">Manajemen Data Armada Mobil</h4>
              <p class="mb-0 opacity-75">Kelola Data Armada Mobil rental SEANDAINYA TRANS.</p>
            </div>
          </div> 
        </div>
          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif
      <div class="container-fluid px-3 px-lg-4 py-4">
          <section class="panel">
            <div class="panel-header">
              <div>
              <h2 class="h5 mb-1 section-title">
              <i class="bi bi-table" aria-hidden="true"></i>
              <span>Tabel Data</span></h2>
              <p class="text-muted mb-0">Pencarian tabel data mobil responsif.</p>
              </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <form action="{{ route('admin.mobil.index') }}" method="GET" class="d-flex gap-2">
              <input type="text" name="q" value="{{ request('q') }}"
                class="form-control" placeholder="Cari nama mobil...">
              <button type="submit" class="btn-custom btn btn-primary">
              <i class="bi bi-search"></i> Cari
              </button>
              </form>
              <a href="{{ route('admin.mobil.create') }}" class="btn-custom btn btn-primary">
              <i class="bi bi-plus-lg"></i> Tambah Mobil
              </a>
            </div>
            </div>
            <div class="table-responsive"><table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
          <table class="table-custom table table-bordered table-striped align-middle">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Gambar</th>
                  <th>Armada & Kategori</th>
                  <th>Tarif Dalam Kota</th>
                  <th>Tarif Luar Kota</th>
                  <th>Tarif Luar Pulau</th>
                  <th>Stok</th>
                  <th class="text-end">Aksi</th>
                </tr>
            
              </thead>
            <tbody>
              @forelse ($mobils as $mobil)
              <tr>
                <td>{{ $mobils->firstItem() + $loop->index }}</td>
                <td>
                  <img src="{{ $mobil->gambar_url }}" alt="Gambar {{ $mobil->nama_mobil }}" class="img-thumbnail" style="max-height: 50px;">
                </td>
                <td class="table-product-name">
                  {{ $mobil->nama_mobil}} <br> {{ $mobil->jenisKendaraan->nama_jenis_kendaraan }} <br> {{ $mobil->transmisi }} <br> {{ $mobil->kapasitas_penumpang }}</td>
                <td> Rp {{ number_format($mobil->harga_lepas_kunci, 0, ',', '.') }} <br> Rp {{ number_format($mobil->harga_dengan_sopir, 0, ',', '.') }} <br> Rp{{ number_format($mobil->harga_all_in, 0, ',', '.') }}</td>
                <td> @if ($mobil->harga_lk_luar_kota) Rp {{ number_format($mobil->harga_lk_luar_kota, 0, ',', '.') }} @else - @endif <br> @if ($mobil->harga_ds_luar_kota) Rp {{ number_format($mobil->harga_ds_luar_kota, 0, ',', '.') }} @else - @endif <br> @if ($mobil->harga_ai_luar_kota) Rp {{ number_format($mobil->harga_ai_luar_kota, 0, ',', '.') }} @else - @endif </td>
                <td> @if ($mobil->harga_lk_luar_pulau) Rp{{ number_format($mobil->harga_lk_luar_pulau, 0, ',', '.') }} @else - @endif <br> @if ($mobil->harga_ds_luar_pulau) Rp {{ number_format($mobil->harga_ds_luar_pulau, 0, ',', '.') }} @else - @endif <br> @if ($mobil->harga_ai_luar_pulau) Rp {{ number_format($mobil->harga_ai_luar_pulau, 0, ',', '.') }} @else - @endif </td>
                <td>{{ $mobil->stok }}
                  <br>
                  @if ($mobil->stok > 0)
                <span class="badge-table success">Tersedia</span>
                  @else
                <span class="badge-table failed">Habis</span>
                  @endif</td>
                <td class="text-end">
                  <div class="d-flex align-items-center justify-content-end gap-2">
                  <a href="{{ route('admin.mobil.edit', $mobil) }}" class="btn-custom btn-custom-warning btn-custom-sm">Edit</a> 
                  <a href="{{ route('admin.mobil.show', $mobil) }}" class="btn-custom btn-custom-info btn-custom-sm">Detail</a>
                  <form action="{{ route('admin.mobil.destroy', $mobil) }}" class="d-inline" method="POST"
                    onsubmit="return confirm('Hapus mobil ini?')">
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
                <td colspan="8" class="text-center">Belum ada data armada mobil.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
          {{ $mobils->links() }}
        </div>
</main>
@endsection