@extends('layouts.user')

@section('content')

<div class="container py-5">
    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
     @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No.</th>
                <th>Mobil</th>
                <th>Paket Layanan</th>
                <th>Tanggal Mulai s/d Tanggal Selesai</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $booking->mobil->nama_mobil }}</td>
                <td>{{ $booking->paket_layanan }}</td>
                <td>{{ $booking->tanggal_mulai }} s/d {{ $booking->tanggal_selesai }}</td>
                <td> Rp {{ number_format($booking->total_harga, 0, ',', '.') }} </td>
                <td>{{ $booking->status }}</td>
            </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection