@extends('layouts.admin')

@section('title', 'Data Mobil')
@section('subtitle', 'Kelola data mobil di sistem')
@section('content')


      <main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Data</p>
                <h1 class="h3 mb-1">Manajemen Data Armada Mobil</h1>
                <p class="text-muted mb-0">Use responsive, searchable tables for operational records.</p>
              </div>
            </div>
            
          </div>

          <section class="panel">
            <div class="panel-header">
              <div>
              <h2 class="h5 mb-1 section-title">
              <i class="bi bi-table" aria-hidden="true"></i>
              <span>Advanced Table</span></h2>
              <p class="text-muted mb-0">Searchable responsive table for orders and customer data.</p>
              </div>
              <input class="form-control form-control-sm table-search" type="search" placeholder="Search orders" data-table-search="ordersTable" aria-label="Search orders">
            </div>
            <div class="table-responsive"><table class="table align-middle mb-0" id="ordersTable" data-searchable-table>
              <thead>
                <tr>
                  <th>No</th>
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
                <td class="fw-semibold">{{ $loop->iteration }}</td>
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
                  <a href="#" class="btn btn-light btn-sm">Edit</a>
                  <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="text-center">Belum ada data armada mobil.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </main>

@endsection