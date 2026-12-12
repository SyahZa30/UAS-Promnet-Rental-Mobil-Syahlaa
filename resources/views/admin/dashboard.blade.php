@extends ('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')
@section('content')

<main class="dashboard-content">
        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="card border-0 shadow-sm text-white mt-3 mb-3" style="background: linear-gradient(135deg, #1d4ed8, #3b82f6);">
            <div class="card-body p-4">
              <p class="text-uppercase small fw-semibold mb-1 opacity-75">Dashboard Admin</p>
              <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}!</h4>
              <p class="mb-0 opacity-75">Kelola armada mobil, jenis kendaraan, dan data pesanan rental SEANDAINYA TRANS.</p>
            </div>
          </div>
              <div class="row g-3 mt-2">
                <div class="col-md-4">
                  <div class="card border-0 shadow-sm h-100 border-top border-primary border-4">
                    <div class="card-body">
                      <div class="mb-2 fs-3">
                        <i class="bi bi-car-front-fill text-primary"></i>
                    <h5>Data Mobil</h5>
                    <h2 class="fw-bold text-primary my-1">{{ $totalMobil }} Unit</h2>
                    <p>Kelola unit armada, tarif sewa, dan stok mobil.</p>
                    <a href="{{ route('admin.mobil.index') }}" class="btn btn-primary btn-sm">Kelola Mobil</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card border-0 shadow-sm h-100 border-top border-warning border-4">
                    <div class="card-body">
                      <div class="mb-2 fs-3">
                        <i class="bi bi-tags-fill text-warning"></i>
                    <h5>Jenis Kendaraan</h5>
                    <h2 class="fw-bold text-warning my-1">{{ $totalJenis }} Kategori</h2>
                    <p>Kelola kategori dan tipe jenis kendaraan armada.</p>
                    <a href="{{ route('admin.jenis-kendaraan.index') }}" class="btn btn-primary btn-sm">Kelola Kendaraan</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="card border-0 shadow-sm h-100 border-top border-success border-4">
                    <div class="card-body">
                      <div class="mb-2 fs-3">
                        <i class="bi bi-receipt-cutoff text-success"></i>
                    <h5>Data Pesanan</h5>
                    <h2 class="fw-bold text-success my-1">{{ $totalPesanan }} Pesanan</h2>
                    <p>Pantau dan verifikasi status pesanan penyewaan pelanggan.</p>
                    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-primary btn-sm">Kelola Pesanan</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
        </div>
      </main>

@endsection