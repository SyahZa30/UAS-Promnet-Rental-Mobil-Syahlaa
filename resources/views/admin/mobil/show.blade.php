@extends('layouts.admin')
 
@section('content')
<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">
<section class="panel">
  <div class="text-start">
    <h4 class="mb-3">{{ $mobil->nama_mobil }}</h4> {{--judul nama mobil--}}
    <img src="{{ $mobil->gambar_url }}" alt="Gambar {{ $mobil->nama_mobil }}" {{--menampilkan foto utama mobil--}}
     class="img-thumbnail mb-3" style="max-height: 220px;">

 
    <table class="table table-borderless" style="max-width: 560px;">
      <tr>
        <th style="width: 160px;">Nama Kendaraan</th>
        <td>{{ $mobil->nama_mobil }}</td>
      </tr>
      <tr>
        <th>Jenis Kendaraan</th>
        <td>{{ $mobil->jenisKendaraan->nama_jenis_kendaraan }}</td> {{--penggunaan Relasi Model belongsto $mobil, langsung memanggil relasi jenisKendaraan untuk mengambil nama kategorinya--}}
      </tr>
      <tr>
        <th>kapasitas Penumpang</th>
        <td>{{ $mobil->kapasitas_penumpang }}</td>
      </tr>
      <tr>
        <th>Tahun Keluaran</th>
        <td>{{ $mobil->tahun_keluaran }}</td>
      </tr>
      <tr>
        <th>Transmisi</th>
        <td>{{ $mobil->transmisi }}</td>
      </tr>
      <tr>
        <th>Stok</th>
        <td>{{ $mobil->stok }}</td>
      </tr>
      <tr>
        <th>Status</th>
        <td>
          @if ($mobil->stok > 0)
            <span class="badge-table success">Tersedia</span> {{--stok lebih dari nol maka tersedia, stok kurang dari nol maka habis--}}
          @else
            <span class="badge-table failed">Habis</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Gambar</th>
        <td>
          @if ($mobil->gambar)
            <img src="{{ asset('storage/' . $mobil->gambar) }}" alt="{{ $mobil->nama_mobil }}" class="img-fluid" style="max-height: 200px;">
          @else
            <p class="text-muted">Tidak ada gambar</p>
          @endif
        </td>
      </tr>
        <tr>
            <th>Harga Lepas Kunci</th>
            <td>Rp {{ number_format($mobil->harga_lepas_kunci, 0, ',', '.') }}</td> {{--memformat angka mentah di database--}}
        </tr>
        <tr>
            <th>Harga Dengan Sopir</th>
            <td>Rp {{ number_format($mobil->harga_dengan_sopir, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Harga All In</th>
            <td>Rp {{ number_format($mobil->harga_all_in, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Harga Lepas KunciLuar Kota</th>
            <td>
                @if ($mobil->harga_lk_luar_kota)
                    Rp {{ number_format($mobil->harga_lk_luar_kota, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Harga Dengan Sopir Luar Kota</th>
            <td>
                @if ($mobil->harga_ds_luar_kota)
                    Rp {{ number_format($mobil->harga_ds_luar_kota, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Harga All In Luar Kota</th>
            <td>
                @if ($mobil->harga_ai_luar_kota)
                    Rp {{ number_format($mobil->harga_ai_luar_kota, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Harga Lepas Kunci Luar Pulau</th>
            <td>
                @if ($mobil->harga_lk_luar_pulau)
                    Rp {{ number_format($mobil->harga_lk_luar_pulau, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Harga Dengan Sopir Luar Pulau</th>
            <td>
                @if ($mobil->harga_ds_luar_pulau)
                    Rp {{ number_format($mobil->harga_ds_luar_pulau, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        <tr>
            <th>Harga All In Luar Pulau</th>
            <td>
                @if ($mobil->harga_ai_luar_pulau)
                    Rp {{ number_format($mobil->harga_ai_luar_pulau, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
    </table>
 
    <div class="d-flex gap-2">
      <a href="{{ route('admin.mobil.edit', $mobil) }}" class="btn-custom btn-custom-warning"> {{--objek $mobil menuju halaman form ubah data--}}
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.mobil.index') }}" class="btn-custom btn-custom-secondary"> {{--mengarahkan admin pulang ke daftar utama armada mobil--}}
        Kembali
      </a>
    </div>
  </div>
</section>
</div>
</main>
@endsection
