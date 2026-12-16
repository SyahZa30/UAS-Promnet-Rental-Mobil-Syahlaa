<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="{{ route('admin.dashboard') }}" aria-label="adminHMD dashboard">
          <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">SEANDAINYA TRANS</span>
            <span class="brand-subtitle">Admin dasboard</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
      {{--warna menu aktif secara otomatis sesuai halaman yang dibuka--}}
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" aria-current="page">
          <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
          <span class="nav-text">Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.mobil.*') ? 'active' : '' }}" href="{{ route('admin.mobil.index') }}">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Data Mobil</span>
        </a>
        <!-- data jenis kendaraan -->
      <a class="nav-link {{ request()->routeIs('admin.jenis-kendaraan.*') ? 'active' : '' }}" href="{{ route('admin.jenis-kendaraan.index') }}">
        <span class="nav-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
        <span class="nav-text">Data Jenis Kendaraan</span>
      </a>

      <!--Data Pesenan -->
       <a class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">
          <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
          <span class="nav-text">Data Pesanan</span>
        </a>
      </nav>
        
      <div class="sidebar-user">
        <img class="avatar-img avatar-md sidebar-user-avatar" src="{{ asset('assetsAdmin/images/avatar/avatar-21.jpg') }}" alt="Admin Hasan">
        <strong>{{ Auth::user()->name }}</strong> {{--mencetak nama admin yg sedang login--}}
        <small>{{ Auth::user()->email }}</small>
      </div>

      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">System running smoothly</span>
      </div>
    </aside>