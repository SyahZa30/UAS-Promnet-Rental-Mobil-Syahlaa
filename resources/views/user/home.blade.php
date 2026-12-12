@extends('layouts.user')

@section('content')

<!-- Carousel Start -->
        <div class="header-carousel">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="{{ asset('assetsUser/img/carousel-2.jpg') }}" class="img-fluid w-100" alt="First slide"/>
                        <div class="carousel-caption">
                            <div class="container py-4">
                                <div class="row g-5">
                                    <div class="col-lg-6 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                        <div class="bg-secondary rounded p-5">
                                            <h4 class="text-white mb-4">RESERVASI MOBIL SEGERA</h4>
                                            <form action="{{ route('booking.store') }}" method= "POST">
                                            @csrf
                                                <div class="row g-3">
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <select class="form-select" name="mobil_id" aria-label="Default select example" required>
                                                            <option selected>Select Your Car type</option>
                                                            @foreach ($mobils as $mobil)
                                                            <option value="{{ $mobil->id }}">{{ $mobil->nama_mobil }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <select class="form-select" name="paket_layanan" aria-label="Default select example" required>
                                                            <option selected disabled>Pilih Paket Layanan</option>
                                                            <option value="harga_lepas_kunci">Harga Lepas Kunci Dalam Kota</option>
                                                            <option value="harga_dengan_sopir">Harga Dengan Sopir Dalam Kota</option>
                                                            <option value="harga_all_in">Harga AllIn Dalam Kota</option>
                                                            <option value="harga_lk_luar_kota">Harga Lepas Kunci Luar Kota</option>
                                                            <option value="harga_ds_luar_kota">Harga Dengan Sopir Luar Kota</option>
                                                            <option value="harga_ai_luar_kota">Harga AllIn Luar Kota</option>
                                                            <option value="harga_lk_luar_pulau">Harga Lepas Kunci Luar Pulau</option>
                                                            <option value="harga_ds_luar_pulau">Harga Dengan Sopir Luar Pulau</option>
                                                            <option value="harga_ai_luar_pulau">Harga AllIn Luar Pulau</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-map-marker-alt"></span><span class="ms-1">Lokasi Jemput</span>
                                                            </div>
                                                            <input class="form-control" type="text" name="lokasi_jemput" placeholder="Enter a City or Airport" aria-label="Enter a City or Airport">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-map-marker-alt"></span><span class="ms-1">Lokasi Antar</span>
                                                            </div>
                                                            <input class="form-control" type="text" name="lokasi_antar" placeholder="Enter a City or Airport" aria-label="Enter a City or Airport">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-calendar-alt"></span><span class="ms-1">Tanggal & Jam Mulai</span>
                                                            </div>
                                                            <input class="form-control" type="date" name="tanggal_mulai" required>
                                                            <select class="form-select ms-3" name="jam_mulai" aria-label="Default select example">
                                                                <option selected>12:00AM</option>
                                                                <option value="08:00">08:00</option>
                                                                <option value="09:00">09:00</option>
                                                                <option value="10:00">10:00</option>
                                                                <option value="11:00">11:00</option>
                                                                <option value="12:00">12:00</option>
                                                                <option value="13:00">13:00</option>
                                                                <option value="14:00">14:00</option>
                                                                <option value="15:00">15:00</option>
                                                                <option value="16:00">16:00</option>
                                                                <option value="17:00">17:00</option>
                                                                <option value="18:00">18:00</option>
                                                                <option value="19:00">19:00</option>
                                                                <option value="20:00">20:00</option>
                                                                <option value="21:00">21:00</option>
                                                                <option value="22:00">22:00</option>
                                                                <option value="23:00">23:00</option>
                                                                <option value="00:00">00:00</option>
                                                                <option value="01:00">01:00</option>
                                                                <option value="02:00">02:00</option>
                                                                <option value="03:00">03:00</option>
                                                                <option value="04:00">04:00</option>
                                                                <option value="05:00">05:00</option>
                                                                <option value="06:00">06:00</option>
                                                                <option value="07:00">07:00</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-calendar-alt"></span><span class="ms-1">Tanggal & Jam Selesai</span>
                                                            </div>
                                                            <input class="form-control" type="date" name="tanggal_selesai" required>
                                                            <select class="form-select ms-3" name="jam_selesai" aria-label="Default select example">
                                                                <option selected>12:00AM</option>
                                                                <option value="08:00">08:00</option>
                                                                <option value="09:00">09:00</option>
                                                                <option value="10:00">10:00</option>
                                                                <option value="11:00">11:00</option>
                                                                <option value="12:00">12:00</option>
                                                                <option value="13:00">13:00</option>
                                                                <option value="14:00">14:00</option>
                                                                <option value="15:00">15:00</option>
                                                                <option value="16:00">16:00</option>
                                                                <option value="17:00">17:00</option>
                                                                <option value="18:00">18:00</option>
                                                                <option value="19:00">19:00</option>
                                                                <option value="20:00">20:00</option>
                                                                <option value="21:00">21:00</option>
                                                                <option value="22:00">22:00</option>
                                                                <option value="23:00">23:00</option>
                                                                <option value="00:00">00:00</option>
                                                                <option value="01:00">01:00</option>
                                                                <option value="02:00">02:00</option>
                                                                <option value="03:00">03:00</option>
                                                                <option value="04:00">04:00</option>
                                                                <option value="05:00">05:00</option>
                                                                <option value="06:00">06:00</option>
                                                                <option value="07:00">07:00</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3" style="border radius: 5px;">
                                                        <button class="btn btn-light w-100 py-2" type="submit">Booking Sekarang</button>
                                                    </div>
                                                
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                        <div class="text-start">
                                            <h1 class="display-5 text-white">Dapatkan Diskon 15% off Jika Memesan Perjalanan Sekarang!</h1>
                                            <p>-Sahabat Rental Kemanapun Kamu Pergi-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('assetsUser/img/carousel-1.jpg') }}" class="img-fluid w-100" alt="First slide"/>
                        <div class="carousel-caption">
                            <div class="container py-4">
                                <div class="row g-5">
                                    <div class="col-lg-6 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s" style="animation-delay: 1s;">
                                        <div class="bg-secondary rounded p-5">
                                            <h4 class="text-white mb-4">CONTINUE CAR RESERVATION</h4>
                                            <form>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <select class="form-select" aria-label="Default select example">
                                                            <option selected>Select Your Car type</option>
                                                            <option value="1">VW Golf VII</option>
                                                            <option value="2">Audi A1 S-Line</option>
                                                            <option value="3">Toyota Camry</option>
                                                            <option value="4">BMW 320 ModernLine</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-map-marker-alt"></span><span class="ms-1">Pick Up</span>
                                                            </div>
                                                            <input class="form-control" type="text" placeholder="Enter a City or Airport" aria-label="Enter a City or Airport">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <a href="#" class="text-start text-white d-block mb-2">Need a different drop-off location?</a>
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-map-marker-alt"></span><span class="ms-1">Drop off</span>
                                                            </div>
                                                            <input class="form-control" type="text" placeholder="Enter a City or Airport" aria-label="Enter a City or Airport">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-calendar-alt"></span><span class="ms-1">Pick Up</span>
                                                            </div>
                                                            <input class="form-control" type="date">
                                                            <select class="form-select ms-3" aria-label="Default select example">
                                                                <option selected>12:00AM</option>
                                                                <option value="1">1:00AM</option>
                                                                <option value="2">2:00AM</option>
                                                                <option value="3">3:00AM</option>
                                                                <option value="4">4:00AM</option>
                                                                <option value="5">5:00AM</option>
                                                                <option value="6">6:00AM</option>
                                                                <option value="7">7:00AM</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="input-group">
                                                            <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                                                                <span class="fas fa-calendar-alt"></span><span class="ms-1">Drop off</span>
                                                            </div>
                                                            <input class="form-control" type="date">
                                                            <select class="form-select ms-3" aria-label="Default select example">
                                                                <option selected>12:00AM</option>
                                                                <option value="1">1:00AM</option>
                                                                <option value="2">2:00AM</option>
                                                                <option value="3">3:00AM</option>
                                                                <option value="4">4:00AM</option>
                                                                <option value="5">5:00AM</option>
                                                                <option value="6">6:00AM</option>
                                                                <option value="7">7:00AM</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <button class="btn btn-light w-100 py-2">Book Now</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight" data-delay="1s" style="animation-delay: 1s;">
                                        <div class="text-start">
                                            <h1 class="display-5 text-white">Get 15% off your rental! Choose Your Model </h1>
                                            <p>Treat yourself in USA</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->

        <!-- Features Start -->
        <div class="container-fluid feature py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                    <h1 class="display-5 text-capitalize mb-3">Keunggulan <span class="text-primary">SEANDAINYA TRANS</span></h1>
                    <p class="mb-0">Seandainya Trans menghadirkan solusi sewa mobil terbaik, aman, dan tepercaya untuk segala kebutuhan perjalanan Anda, kapan saja dan di mana saja.</p>
                </div>
                <div class="row g-4 align-items-center">
                    <div class="col-xl-4">
                        <div class="row gy-4 gx-0">
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <span class="fa fa-trophy fa-2x"></span>
                                    </div>
                                    <div class="ms-4">
                                        <h5 class="mb-3">Layanan Kelas Utama</h5>
                                        <p class="mb-0">Nikmati kenyamanan premium dengan armada mobil terbaik dan terawat demi perjalanan yang berkesan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <span class="fa fa-road fa-2x"></span>
                                    </div>
                                    <div class="ms-4">
                                        <h5 class="mb-3">Tersedia Layanan 24/7</h5>
                                        <p class="mb-0">Tim darurat kami siap siaga membantu Anda kapan saja dan di mana saja jika terjadi kendala di jalan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                        <img src="{{ asset('assetsUser/img/features-img.png') }}" class="img-fluid w-100" style="object-fit: cover;" alt="Img">
                    </div>
                    <div class="col-xl-4">
                        <div class="row gy-4 gx-0">
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                <div class="feature-item justify-content-end">
                                    <div class="text-end me-4">
                                        <h5 class="mb-3">Harga Hemat & Transparan</h5>
                                        <p class="mb-0">Layanan antar dan jemput kendaraan langsung ke lokasi Anda tanpa biaya tambahan.</p>
                                    </div>
                                    <div class="feature-icon">
                                        <span class="fa fa-tag fa-2x"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                                <div class="feature-item justify-content-end">
                                    <div class="text-end me-4">
                                        <h5 class="mb-3">Keunggulan Layanan Kami</h5>
                                        <p class="mb-0">Seandainya Trans menghadirkan solusi sewa mobil terbaik, aman, dan tepercaya untuk segala kebutuhan perjalanan Anda, kapan saja dan di mana saja.</p>
                                    </div>
                                    <div class="feature-icon">
                                        <span class="fa fa-map-pin fa-2x"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Features End -->

        <!-- About Start -->
        <div class="container-fluid overflow-hidden about py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                        <div class="about-item">
                            <div class="pb-5">
                                <h1 class="display-5 text-capitalize">Tentang <span class="text-primary">SEANDAINYA TRANS</span></h1>
                                <p class="mb-0">Mewujudkan setiap rencana perjalanan Anda menjadi kenyataan. Seandainya Trans hadir memberikan solusi sewa mobil yang nyaman, aman, dan tepercaya untuk menemani setiap langkah Anda.
                                </p>
                            </div>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="about-item-inner border p-4">
                                        <div class="about-icon mb-4">
                                            <img src="{{ asset('assetsUser/img/about-icon-1.png') }}" class="img-fluid w-50 h-50" alt="Icon">
                                        </div>
                                        <h5 class="mb-3">Visi Kami</h5>
                                        <p class="mb-0">Menghadirkan pilihan armada prima, proses sewa yang praktis, serta tarif bersahabat agar siapa pun bisa berkendara tanpa rasa khawatir.</p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="about-item-inner border p-4">
                                        <div class="about-icon mb-4">
                                            <img src="{{ asset('assetsUser/img/about-icon-2.png') }}" class="img-fluid h-50 w-50" alt="Icon">
                                        </div>
                                        <h5 class="mb-3">Misi Kami</h5>
                                        <p class="mb-0">Menghadirkan pilihan armada prima, proses sewa yang praktis, serta tarif bersahabat agar siapa pun bisa berkendara tanpa rasa khawatir.</p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-item my-4">Jangan biarkan rencana liburan atau urusan bisnis hanya sebatas "seandainya". Bersama Seandainya Trans, perjalanan impian Anda siap dimulai hari ini dengan armada terbaik kami.
                            </p>
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="text-center rounded bg-secondary p-4">
                                        <h1 class="display-6 text-white">6</h1>
                                        <h5 class="text-light mb-0">Tahun Pengalaman</h5>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="rounded">
                                        <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Pilihan armada lengkap, bersih, dan terawat rutin</p>
                                        <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Booking mudah dan cepat, tanpa syarat yang berbelit</p>
                                        <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Tersedia paket lepas kunci maupun dengan sopir profesional</p>
                                        <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> Layanan responsif dan siap membantu di setiap rute perjalanan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                        <div class="about-img">
                            <div class="img-1">
                                <img src="{{ asset('assetsUser/img/about-img.jpg') }}" class="img-fluid rounded h-100 w-100" alt="">
                            </div>
                            <div class="img-2">
                                <img src="{{ asset('assetsUser/img/about-img-1.jpg') }}" class="img-fluid rounded w-100" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Fact Counter -->
        <div class="container-fluid counter bg-secondary py-5">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="counter-item text-center">
                            <div class="counter-item-icon mx-auto">
                                <i class="fas fa-thumbs-up fa-2x"></i>
                            </div>
                            <div class="counter-counting my-3">
                                <span class="text-white fs-2 fw-bold" data-toggle="counter-up">829</span>
                                <span class="h1 fw-bold text-white">+</span>
                            </div>
                            <h4 class="text-white mb-0">Pelanggan Puas</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="counter-item text-center">
                            <div class="counter-item-icon mx-auto">
                                <i class="fas fa-car-alt fa-2x"></i>
                            </div>
                            <div class="counter-counting my-3">
                                <span class="text-white fs-2 fw-bold" data-toggle="counter-up">15</span>
                                <span class="h1 fw-bold text-white">+</span>
                            </div>
                            <h4 class="text-white mb-0">Pilihan Armada</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="counter-item text-center">
                            <div class="counter-item-icon mx-auto">
                                <i class="fas fa-building fa-2x"></i>
                            </div>
                            <div class="counter-counting my-3">
                                <span class="text-white fs-2 fw-bold" data-toggle="counter-up">127</span>
                                <span class="h1 fw-bold text-white">+</span>
                            </div>
                            <h4 class="text-white mb-0">Lokasi Layanan</h4>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="counter-item text-center">
                            <div class="counter-item-icon mx-auto">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="counter-counting my-3">
                                <span class="text-white fs-2 fw-bold" data-toggle="counter-up">589</span>
                                <span class="h1 fw-bold text-white">+</span>
                            </div>
                            <h4 class="text-white mb-0">Ribu Kilometer Ditempuh</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fact Counter -->

        <!-- Services Start -->
        <div class="container-fluid service py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                    <h1 class="display-5 text-capitalize mb-3">Layanan<span class="text-primary"> SEANDAINYA TRANS</span></h1>
                    <p class="mb-0">Kami menyediakan berbagai pilihan layanan sewa mobil yang fleksibel, nyaman, dan aman untuk memenuhi segala kebutuhan perjalanan Anda, baik di dalam maupun luar kota.
                    </p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-phone-alt fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Pemesanan Cepat</h5>
                            <p class="mb-0">Booking mobil kapan saja dengan mudah melalui telepon, WhatsApp, atau langsung lewat website kami.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-money-bill-alt fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Tarif Spesial</h5>
                            <p class="mb-0">Dapatkan penawaran harga sewa terbaik dengan paket harian, mingguan, maupun bulanan yang lebih hemat.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-road fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Sewa Sekali Jalan</h5>
                            <p class="mb-0">Fleksibilitas penuh untuk perjalanan antar kota tanpa perlu repot mengembalikan mobil ke titik awal.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-umbrella fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Perlindungan Asuransi</h5>
                            <p class="mb-0">Perjalanan jauh lebih tenang dengan perlindungan asuransi kendaraan dan keselamatan selama masa sewa.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-building fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Antar Kota, Provinsi, dan Antar Pulau</h5>
                            <p class="mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Reprehenderit ipsam quasi quibusdam ipsa perferendis iusto?</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="service-item p-4">
                            <div class="service-icon mb-4">
                                <i class="fa fa-car-alt fa-2x"></i>
                            </div>
                            <h5 class="mb-3">Paket Harian & Bulanan</h5>
                            <p class="mb-0">Durasi sewa super fleksibel mulai dari hitungan jam, harian, hingga kontrak bulanan untuk kebutuhan pribadi maupun perusahaan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services End -->

        <!-- Car Steps Start -->
        <div class="container-fluid steps py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                    <h1 class="display-5 text-capitalize text-white mb-3">Alur Pemesanan<span class="text-primary"> di SEANDAINYA TRANS</span></h1>
                    <p class="mb-0 text-white">Proses penyewaan mobil di Seandainya Trans dirancang super praktis dan cepat. Cukup ikuti tiga langkah mudah di bawah ini untuk memulai perjalanan Anda.
                    </p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="steps-item p-4 mb-4">
                            <h4>Buat Pesanan</h4>
                            <p class="mb-0">Daftar akun, isi formulir pemesanan, atau hubungi admin kami untuk menentukan jadwal serta paket sewa yang Anda butuhkan.</p>
                            <div class="setps-number">01.</div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="steps-item p-4 mb-4">
                            <h4>Pilih Armada</h4>
                            <p class="mb-0">Tentukan mobil impian Anda dari katalog armada kami yang lengkap, bersih, dan siap jalan.</p>
                            <div class="setps-number">02.</div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="steps-item p-4 mb-4">
                            <h4>Nikmati Perjalanan</h4>
                            <p class="mb-0">Unit siap diantar atau diambil sesuai jadwal, dan Anda siap berkendara dengan aman serta nyaman!</p>
                            <div class="setps-number">03.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Car Steps End -->


        <!-- Testimonial Start -->
        <div class="container-fluid testimonial pb-5">
            <div class="container pb-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                    <h1 class="display-5 text-capitalize mb-3">Ulasan <span class="text-primary">Pelanggan Kami</span></h1>
                    <p class="mb-0">Kepuasan pelanggan adalah prioritas utama kami. Simak pengalaman nyata dari mereka yang telah mempercayakan perjalanan bersama Seandainya Trans.
                    </p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><i class="fa fa-quote-right fa-2x"></i>
                        </div>
                        <div class="testimonial-inner p-4">
                            <img src="{{ asset('assetsUser/img/testimonial-1.jpg') }}" class="img-fluid" alt="">
                            <div class="ms-4">
                                <h4>Furry Pratama</h4>
                                <p>Karyawan Swasta</p>
                                <div class="d-flex text-primary">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top rounded-bottom p-4">
                            <p class="mb-0">Pelayanan sangat memuaskan! Mobil datang tepat waktu dalam kondisi bersih, wangi, dan prima. Proses booking di website juga gampang banget, tidak pakai ribet. Pasti bakal langganan di Seandainya Trans.</p>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><i class="fa fa-quote-right fa-2x"></i>
                        </div>
                        <div class="testimonial-inner p-4">
                            <img src="{{ asset('assetsUser/img/testimonial-2.jpg') }}" class="img-fluid" alt="">
                            <div class="ms-4">
                                <h4>Ratna Sari</h4>
                                <p>Pengusaha Kuliner</p>
                                <div class="d-flex text-primary">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star text-body"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top rounded-bottom p-4">
                            <p class="mb-0">Sangat terbantu dengan layanan sewa plus sopir dari Seandainya Trans untuk perjalanan bisnis ke luar kota. Sopirnya ramah, hafal jalan, dan menyetir dengan sangat aman serta nyaman.</p>
                        </div>
                    </div>
                    <div class="testimonial-item">
                        <div class="testimonial-quote"><i class="fa fa-quote-right fa-2x"></i>
                        </div>
                        <div class="testimonial-inner p-4">
                            <img src="{{ asset('assetsUser/img/testimonial-3.jpg') }}" class="img-fluid" alt="">
                            <div class="ms-4">
                                <h4>Hendra Wijaya</h4>
                                <p>Pegawai Negeri Sipil (PNS)</p>
                                <div class="d-flex text-primary">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top rounded-bottom p-4">
                            <p class="mb-0">Pilihan armadanya lengkap dan terawat semua. Kemarin pakai paket All In untuk acara keluarga di luar kota, perjalanan jadi tenang dan bebas capek. Terima kasih Seandainya Trans!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

@endsection