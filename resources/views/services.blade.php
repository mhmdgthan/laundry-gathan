@extends('layouts.main')
@section('content')
    <main>
        <!--? Hero Start -->
        <div class="slider-area2 section-bg2 hero-overly" data-background="assets/img/hero/hero2.png">
            <div class="slider-height2 d-flex align-items-center">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap hero-cap2">
                                <h2>Layanan kami</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hero End -->
      <section class="services-area pt-top border-bottom pb-20 mb-60">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <span class="element">Layanan kami</span>
                    <h2>beginilah cara kami bekerja</h2>
                </div>
            </div>
        </div>

        <div class="row">
            @forelse($steps as $step)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-cat text-center">
                        <div class="cat-icon">
                            @if($step->icon_image)
                                 <img src="{{ asset('assets/img/icon/'.$step->icon_image) }}" alt="{{ $step->title }}">
                            @else
                                <img src="{{ asset('assets/img/icon/default-service.svg') }}" alt="default">
                            @endif
                        </div>
                        <div class="cat-cap">
                            <h5>
                                <span class="step-number">{{ $step->order_number ?? $loop->iteration }}.</span>
                                <a href="#">{{ $step->title }}</a>
                            </h5>
                            <p>{{ $step->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Belum ada data langkah proses.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
    <!-- Services Section Start -->
<section class="offer-services pb-bottom2">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <span class="element">Layanan</span>
                    <h2>Layanan yang kami tawarkan</h2>
                </div>
            </div>
        </div>

        <div class="row no-gutters">
           @foreach($services as $key => $service)
                @if($key % 2 == 0)
                    {{-- Gambar kiri, Konten kanan --}}
                    <div class="col-lg-6 col-md-6">
                        <div class="single-offers">
                            <img src="{{ asset('assets/img/gallery/' . $service->thumbnail) }}" 
                                 alt="{{ $service->name }}" 
                                 class="service-image"
                                 onerror="this.src='{{ asset('assets/img/default-service.jpg') }}'">
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="single-offers service-content">
                            <div class="service-bg-pattern">
                                <img src="{{ asset('assets/img/gallery/offers3.png') }}" 
                                     alt="pattern" 
                                     class="bg-pattern"
                                     onerror="this.style.display='none'">
                            </div>
                            <div class="offers-caption text-center">
                                <div class="cat-icon">
                                    <img src="{{ asset('assets/img/icon/offers-icon1.png') }}" 
                                         alt="service icon"
                                         class="service-icon"
                                         onerror="this.src='{{ asset('assets/img/icon/default-icon.png') }}'">
                                </div>
                                <div class="cat-cap">
                                    <h5>
                                        <a href="{{ url('services/' . $service->slug) }}" class="service-link">
                                            {{ $service->name ?? 'Service Name' }}
                                        </a>
                                    </h5>
                                    <p class="service-description">
                                        {{ Str::limit($service->content, 150, '...') }}
                                    </p>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- Konten kiri, Gambar kanan --}}
                    <div class="col-lg-6 col-md-6">
                        <div class="single-offers service-content">
                            <div class="service-bg-pattern">
                                <img src="{{ asset('assets/img/gallery/offers3.png') }}" 
                                     alt="pattern" 
                                     class="bg-pattern"
                                     onerror="this.style.display='none'">
                            </div>
                            <div class="offers-caption text-center">
                                <div class="cat-icon">
                                    <img src="{{ asset('assets/img/icon/offers-icon1.png') }}" 
                                         alt="service icon"
                                         class="service-icon"
                                         onerror="this.src='{{ asset('assets/img/icon/default-icon.png') }}'">
                                </div>
                                <div class="cat-cap">
                                    <h5>
                                        <a href="{{ url('services/' . $service->slug) }}" class="service-link">
                                            {{ $service->name ?? 'Service Name' }}
                                        </a>
                                    </h5>
                                    <p class="service-description">
                                        {{ Str::limit($service->content, 150, '...') }}
                                    </p>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="single-offers">
                            <img src="{{ asset('assets/img/gallery/' . $service->thumbnail) }}" 
                                 alt="{{ $service->name }}" 
                                 class="service-image"
                                 onerror="this.src='{{ asset('assets/img/default-service.jpg') }}'">
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Empty State --}}
        @if($services->count() == 0)
            <div class="row">
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-concierge-bell fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Tidak Ada Layanan yang Tersedia</h4>
                        <p class="text-muted">Kami sedang berupaya menambahkan layanan baru. Silakan periksa kembali nanti.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
<!-- Services Section End -->
        <!--? Want To work -->
        <section class="container">
            <section class="wantToWork-area" data-background="assets/img/gallery/section_bg01.png">
                <div class="wants-wrapper w-padding2">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-xl-8 col-lg-9 col-md-7">
                            <div class="wantToWork-caption wantToWork-caption2">
                                <h2>Hubungi kami untuk layanan</h2>
                                <p>Kami mengirimkan barang ke tempat paling rumit di bumi</p>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-5">
                            <a href="#" class="btn wantToWork-btn"><img src="assets/img/icon/call2.png" alt=""> Pelajari Lebih Lanjut</a>
                        </div>
                    </div>
                </div>
            </section>
        </section>
        <!-- Want To work End -->
      <!-- Testimonials_start -->
<section class="testimonials-area testimonials-overly position-relative">
    <div class="container">
        <div class="border-bottom section-padding40">
            <div class="row">
                <div class="col-xl-12">

                    <!-- testimonial-images (nav thumbnails) -->
                    <div class="testmonial-nav owl-carousel text-center">
                        @foreach($testimonials as $testimonial)
                            <div class="testmonial-thumb">
                                <img src="{{ asset('assets/img/gallery/' . $testimonial->photo_url) }}" 
                                     alt="{{ $testimonial->customer_name }}">
                            </div>
                        @endforeach
                    </div>

                    <!-- testimonial-items (main content) -->
                    <div class="testmonial-item-active owl-carousel text-center">
                        @foreach($testimonials as $testimonial)
                            <div class="testmonial-item">
                                <p class="pera">{{ $testimonial->message }}</p>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p>- {{ $testimonial->customer_name }} 
                                    @if($testimonial->customer_title)
                                        , {{ $testimonial->customer_title }}
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonials_end -->

        <!--?  Map Area start  -->
        <div class="Map-area">
            <img src="assets/img/gallery/Map.png" alt="" class="w-100">
        </div>
        <!-- Map Area End -->
    </main>
   @endsection