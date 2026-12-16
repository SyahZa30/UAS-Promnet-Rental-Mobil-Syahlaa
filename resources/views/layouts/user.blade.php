<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>SEANDAINYA TRANS- Rent Car & Rent to Rent</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        
        <!-- Libraries Stylesheet -->
        <link href="{{ asset('assetsUser/lib/animate/animate.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assetsUser/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{ asset('assetsUser/css/bootstrap.min.css') }}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{ asset('assetsUser/css/style.css') }}" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
            <div class="container">
                <div class="row gx-0 align-items-center" style="height: 45px;">
                    <div class="col-lg-8 text-center text-lg-start mb-lg-0">
                        <div class="d-flex flex-wrap">
                            <a href="https://maps.app.goo.gl/osCS9opR7Wef3XYD8" class="text-muted me-4"><i class="fas fa-map-marker-alt text-primary me-2"></i>Jl. Suci Banjarwangunan, Cirebon</a>
                            <a href="tel:+6281717170481" class="text-muted me-4"><i class="fas fa-phone-alt text-primary me-2"></i>081717170481</a>
                            <a href="mailto:seandainyatranscr@gmail.com" class="text-muted me-0"><i class="fas fa-envelope text-primary me-2"></i>seandainyatranscrb@gmail.com</a>
                        </div>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <div class="d-flex align-items-center justify-content-end">
                            <a href="https://www.facebook.com/syahlaa.ra.1" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/seandainya_transcirebon?jplx=M250ZzJ0dmV3cWs=" class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a href="" class="navbar-brand p-0">
                        <h1 class="display-6 text-primary"><i class="fas fa-car-alt me-3"></i></i>SEANDAINYA TRANS</h1>
                        <!-- <img src="{{ asset('assetsUser/img/logo.png') }}" alt="Logo"> -->
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-auto py-0">
                            <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>                         
                            @auth
                            <a href="{{ route('booking.user') }}" class="nav-item nav-link">Pesanan Saya</a> {{--hanya muncul jika pengguna sudah login--}}
                            @endauth
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Armada Mobil</a>
                                <div class="dropdown-menu m-0">
                                    <a href="{{ route('user.katalog-mobil')}}" class="dropdown-item">Katalog Mobil</a>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center ms-auto">
                            {{-- Tampil hanya untuk tamu (belum login) --}}
                                @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill py-2 px-4 me-2">Sign In</a>
                            <a href="{{ route('register') }}" class="btn btn-primary rounded-pill py-2 px-4">Sign Up</a>
                                @endguest
 
                            {{-- Tampil hanya untuk yang sudah login --}}
                                @auth
                                 @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary rounded-pill py-2 px-4 me-2">Admin</a>
                                @else
                            <span class="me-3 fw-semibold text-dark">Halo, {{ Str::before(Auth::user()->name, ' ') }}</span>
                                 @endif
 
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                            <a href="{{ route('logout') }}" class="btn btn-danger rounded-pill py-2 px-4" style="padding: 12px 20px;"
                            onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                            </form>
                                @endauth
                        </div><!--- END Col -->
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar & Hero End -->

        @yield('content')

        <!-- Footer Start -->
        <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <div class="footer-item">
                                <h4 class="text-white mb-4">Tentang Kami</h4>
                                <p class="mb-3">Sebagai sahabat rental ke mana pun Anda pergi, SEANDAINYA TRANS hadir memberikan solusi transportasi praktis dengan beragam pilihan armada berkualitas dan paket layanan fleksibel sesuai kebutuhan perjalanan Anda.</p>
                            </div>
                            <div class="position-relative">
                                <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5" type="text" placeholder="Enter your email">
                                <button type="button" class="btn btn-secondary rounded-pill position-absolute top-0 end-0 py-2 mt-2 me-2">Subscribe</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-white mb-4">Tautan Cepat</h4>
                            <a href="#"><i class="fas fa-angle-right me-2"></i> Keunggulan SEANDAINYA TRANS</a>
                            <a href="#"><i class="fas fa-angle-right me-2"></i> Tentang SEANDAINYA TRANS</a>
                            <a href="#"><i class="fas fa-angle-right me-2"></i> Layanan SEANDAINYA TRANS</a>
                            <a href="#"><i class="fas fa-angle-right me-2"></i> Alur Pemesanan di SEANDAINYA TRANS</a>
                            <a href="#"><i class="fas fa-angle-right me-2"></i> Ulasan Pelanggan Kami</a>
                            @auth
                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}"><i class="fas fa-angle-right me-2"></i>Admin</a>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-white mb-4">Jam Buka</h4>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Senin - Jumat:</h6>
                                <p class="text-white mb-0">08.00 Pagi - 20.00 Malam</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Sabtu Minggu:</h6>
                                <p class="text-white mb-0">09.00 Pagi - 16.00 Sore</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-0">Vacation:</h6>
                                <p class="text-white mb-0">All Sunday is our vacation</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <div class="footer-item d-flex flex-column">
                            <h4 class="text-white mb-4">Info Kontak</h4>
                            <a href="#"><i class="fa fa-map-marker-alt me-2"></i> Jl. Suci Banjarwangunan, Cirebon</a>
                            <a href="mailto:info@example.com"><i class="fas fa-envelope me-2"></i> seandainyatranscrb@gmail.com</a>
                            <div class="d-flex">
                                <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="https://www.facebook.com/syahlaa.ra.1"><i class="fab fa-facebook-f text-white"></i></a>
                                <a class="btn btn-secondary btn-md-square rounded-circle me-3" href="https://www.instagram.com/seandainya_transcirebon?jplx=M250ZzJ0dmV3cWs="><i class="fab fa-instagram text-white"></i></a>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
        
        <!-- Copyright Start -->
        <div class="container-fluid copyright py-4">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-md-0">
                        <span class="text-body"><a href="#" class="border-bottom text-white"><i class="fas fa-copyright text-light me-2"></i>SEANDAINYA TRANS CIREBON</a>, All right reserved.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end text-body">
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                        Designed By <a class="border-bottom text-white" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a class="border-bottom text-white" href="https://themewagon.com">ThemeWagon</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assetsUser/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('assetsUser/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assetsUser/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assetsUser/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('assetsUser/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    

    <!-- Template Javascript -->
    <script src="{{ asset('assetsUser/js/main.js') }}"></script>
    </body>

</html>