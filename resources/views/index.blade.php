@extends('layouts.main')
@section('content')
 <!-- ? Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/loder.png" alt="">
                </div>
            </div>
        </div>
    </div> 
    <main>
        <!--? slider Area Start-->
        <section class="slider-area hero-overly">
            <div class="slider-active">
                <!-- Single Slider -->
                <div class="single-slider slider-height d-flex align-items-center" style="
           background-image: url('{{ asset('assets/img/hero/' . $hero->image_url) }}');">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-7 col-lg-9 col-md-10 col-sm-9">
                                <div class="hero__caption">
                                    <h1 data-animation="fadeInLeft" data-delay="0.2s"> {{ $hero->title }}</h1>
                                    <p data-animation="fadeInLeft" data-delay="0.4s"> {{ $hero->subtitle }}</p>
                                     @if($hero->button_text)
                                <a href="{{ $hero->button_link }}" class="btn hero-btn" data-animation="fadeInLeft" data-delay="0.7s">
                                    {{ $hero->button_text }}
                                </a>
                            @endif
                                </div>
                            </div>
                        </div>
                    </div>          
                </div>
            </div>
        </section>
        <!-- slider Area End-->
        <!--? Services Area Start -->
       <section class="services-area pt-top border-bottom pb-20 mb-60">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <span class="element">Proses Kami</span>
                    <h2>Beginilah cara kami bekerja</h2>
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

        <!-- Services End -->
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
                                <p>- {{ $testimonial->customer_name }} { {{($testimonial->customer_title)}}}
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
        <!--? Company achievement Start -->
   <!-- Company achievement Start -->
<section class="services-area section-padding40 fix">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8">
                <div class="section-tittle text-center mb-55">
                    <span class="element">Fakta Menarik</span>
                    <h2>Prestasi perusahaan</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($funfacts as $fact)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="single-cat text-center">
                        <div class="cat-cap">
<span>{{ $fact->number_value }}  
    <img src="{{ asset('assets/img/gallery/' . $fact->icon_image) }}" 
         style="width: 24px; height: 24px; object-fit: contain; vertical-align: middle;">
</span>
                            <p>{{ $fact->title }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

        <!-- Company achievement End -->
     <!-- About Area (Home) -->
<section class="about-area2 pb-bottom mt-30">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="about-img">
                   <img src="{{ asset('assets/img/gallery/' . $about->image_url) }}">
                </div>
            </div>
            <div class="col-lg-4 col-md-12">
                <div class="about-caption mb-50">
                    <div class="section-tittle mb-25">
                        <h2>{{ $about->title }}</h2>
                    </div>
                    <p class="mb-20">{{ Str::limit($about->content, 100) }}</p>
                    <a href="/about" class="btn">Tentang Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Area End -->

        <!--?  Map Area start  -->
        <div class="Map-area">
            <img src="assets/img/gallery/Map.png" alt="" class="w-100">
        </div>
        <!-- Map Area End -->
    </main>
<!-- Scroll Up -->
<div id="back-top" >
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>
@endsection