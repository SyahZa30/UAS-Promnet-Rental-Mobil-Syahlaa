@extends('layouts.admin')

@section('content')

        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="card border-0 shadow-sm text-white mt-3 mb-3" style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
            <div class="card-body p-4">
              <p class="text-uppercase small fw-semibold mb-1 opacity-75">Data Pesanan</p>
              <h4 class="fw-bold mb-1">Manajemen Pesanan Armada Mobil</h4>
              <p class="mb-0 opacity-75">Kelola Pesanan Armada Mobil rental SEANDAINYA TRANS.</p>
            </div>
          </div> 
        </div>

<main class="dashboard-content">
<div class="container-fluid px-3 px-lg-4 py-4">
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
     @endif
    <section class="panel">
    <div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Pemesanan</th>
                <th>Mobil</th>
                <th>Paket Layanan</th>
                <th>Tanggal Mulai s/d Tanggal Selesai</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->mobil->nama_mobil }}</td>
                <td>{{ $booking->paket_layanan }}</td>
                <td>{{ $booking->tanggal_mulai }} s/d {{ $booking->tanggal_selesai }}</td>
                <td> Rp {{ number_format($booking->total_harga, 0, ',', '.') }} </td>
                <td>{{ $booking->status }}</td>
                <td><form action="{{ route('admin.pesanan.updateStatus', $booking->id) }}" method="POST">
                    @csrf 
                    @method('PATCH')
                <button type="submit" name="status" value="disetujui" class="btn btn-success btn-sm">Setujui</button>
                <button type="submit" name="status" value="ditolak" class="btn btn-danger btn-sm">Tolak</button>
                    </form></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    </section>
</div>
</main>
@endsection