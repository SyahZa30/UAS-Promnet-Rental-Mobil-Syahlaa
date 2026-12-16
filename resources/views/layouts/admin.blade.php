<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD professional admin dashboard template">
  <title>Dashboard | adminHMD</title>

  <link rel="stylesheet" href="{{ asset('assetsAdmin/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/css/style.css') }}">
  <style>
    .btn-custom
    {padding: 6px 12px; border-radius: 6px; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-weight: 500;}
    .btn-custom-primary
    {background-color: #0d6efd !important; color: #ffffff !important;}
    .btn-custom-warning
    {background-color: #ffc107 !important; color: #000000 !important;}
    .btn-custom-danger
    {background-color: #dc3545 !important; color: #ffffff !important;}
    .btn-custom-info
    {background-color: #0dcaf0 !important; color: #000000 !important;}
  </style>
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    @include('layouts.sidebar-admin') {{--menyisipkan menu samping kiri dari file terpisah--}}

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar"> {{--tombol garis tiga untuk membuka/menutup sidebar.--}}
            <span></span>
            <span></span>
            <span></span>
          </button>
          {{--pencarian Data Mobil dari admin.mobil.index, fungsi request()->routeIs(...) mengecek halaman mana yang sedang dibuka admin ika sedang di halaman Jenis Kendaraan, form pencarian otomatis mengarah ke admin.jenis-kendaraan.index, lalu jika di halaman Pesanan, otomatis mengarah ke admin.pesanan.index--}}
          @php
          $searchAction= route('admin.mobil.index'); 
          if (request()->routeIs('admin.jenis-kendaraan.*')) 
            $searchAction = route('admin.jenis-kendaraan.index');
          elseif (request()->routeIs('admin.pesanan.*'))
            $searchAction = route('admin.pesanan.index');
          @endphp
          <form class="d-none d-md-flex ms-3 flex-grow-1" role="search" action=" {{ $searchAction }}" method="GET">
            <input class="form-control search-input" type="search" placeholder="Cari Data Mobil, Jenis Kendaraan, dan Pesanan" aria-label="Search" name="search" value="{{ request('search') }}">
          </form>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>
            <div class="dropdown">
              <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <span class="notification-dot"></span>
                <i class="bi bi-bell" aria-hidden="true"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end notification-menu">
                <div class="dropdown-header fw-bold text-body">Notifications</div>
                <a class="dropdown-item" href="users.html">
                  <span class="notification-title">New user registered</span>
                  <span class="notification-time">4 minutes ago</span>
                </a>
                <a class="dropdown-item" href="charts.html">
                  <span class="notification-title">Revenue target reached</span>
                  <span class="notification-time">32 minutes ago</span>
                </a>
                <a class="dropdown-item" href="settings.html">
                  <span class="notification-title">Security review completed</span>
                  <span class="notification-time">1 hour ago</span>
                </a>
              </div>
            </div>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="avatar-img avatar-sm rounded-circle object-fit-cover" style="width: 32px; height: 32px;" src="{{ asset('assetsAdmin/images/avatar/avatar-21.jpg') }}" alt="Admin Syahlaa">
                <span class="profile-name d-none d-sm-inline">{{ Auth::user()->name }}</span> {{--Mengambil dan menampilkan nama akun admin yang sedang login--}}
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li> {{--Mengambil dan menampilkan nama akun admin yang sedang login--}}
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Edit Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('user.beranda') }}">Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <form method="POST" action="{{ route('logout') }}"> {{--sebagai standar keamanan Laravel agar user tidak bisa di-logout secara paksa--}}
                  @csrf
                  <button type="submit" class="dropdown-item">Logout</button>
                </form>
              </ul>
            </div>
          </div>
        </div>
      </nav>
                
              @yield('content') {{--Titik lubang tempat seluruh isi halaman anak (seperti dashboard.blade.php atau jenis-kendaraan/index.blade.php) disuntikkan saat dibuka--}}

      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
          <span>SEANDAINYA TRANS CIREBON <br> Developed by <a target="_blank" class="fw-bold text-success" href="https://github.com/SyahZa30">Syahlaa Rihhadatul'Aisy Zahara P</a></span>
        </div>
      </footer>
    </div>
    </div>
  </div>
  <script src="{{ asset('assetsAdmin/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assetsAdmin/js/main.js') }}"></script>
</body>
</html>
