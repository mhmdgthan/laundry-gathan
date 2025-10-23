@extends('layouts.main')

@section('content')
<main>
    <!-- Hero Start -->
    <div class="slider-area2 section-bg2 hero-overly" data-background="{{ asset('assets/img/hero/hero2.png') }}">
        <div class="slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap hero-cap2">
                            <h2>Blog Details</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Blog Area Start -->
    <section class="blog_area single-post-area section-padding">
        <div class="container">
            <div class="row">
                <!-- Konten utama -->
                <div class="col-lg-8 posts-list">
                    <div class="single-post">
                        <div class="feature-img">
                            <img class="img-fluid" src="{{ asset('assets/img/blog/' . $blogs->image) }}" alt="{{ $blogs->title }}">
                        </div>
                        <div class="blog_details">
                            <h2 style="color: #2d2d2d;">{{ $blogs->title }}</h2>
                            <ul class="blog-info-link mt-3 mb-4">
                                <li><i class="fa fa-user"></i> {{ $blogs->author }}</li>
                                <li><i class="fa fa-tags"></i> {{ $blogs->category->category_name }}</li>
                                <li><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($blogs->post_date)->format('d M Y') }}</li>
                            </ul>
                            <p class="excert">{{ $blogs->description }}</p>
                              {{-- Bagian Quote (Hanya contoh, bisa dihapus atau disesuaikan) --}}
                            <div class="quote-wrapper mt-4 mb-4">
                                <div class="quotes">
                                    "{{ Str::limit(strip_tags($blogs->description), 150) }}"
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigasi ke blog sebelumnya dan berikutnya -->
                    <div class="navigation-area">
                        <div class="row">
                            @if($previous)
                                <div class="col-lg-6 col-md-6 nav-left d-flex align-items-center">
                                    <div class="thumb">
                                        <a href="{{ route('blog.show', $previous->id) }}">
                                            <img class="img-fluid" src="{{ asset('assets/img/blog/' . $previous->image) }}" alt="{{ $previous->title }}">
                                        </a>
                                    </div>
                                    <div class="arrow">
                                        <a href="{{ route('blog.show', $previous->id) }}"><span class="lnr text-white ti-arrow-left"></span></a>
                                    </div>
                                    <div class="details">
                                        <p>Prev Post</p>
                                        <a href="{{ route('blog.show', $previous->id) }}"><h4>{{ $previous->title }}</h4></a>
                                    </div>
                                </div>
                            @endif

                            @if($next)
                                <div class="col-lg-6 col-md-6 nav-right d-flex justify-content-end align-items-center">
                                    <div class="details text-right">
                                        <p>Next Post</p>
                                        <a href="{{ route('blog.show', $next->id) }}"><h4>{{ $next->title }}</h4></a>
                                    </div>
                                    <div class="arrow">
                                        <a href="{{ route('blog.show', $next->id) }}"><span class="lnr text-white ti-arrow-right"></span></a>
                                    </div>
                                    <div class="thumb">
                                        <a href="{{ route('blog.show', $next->id) }}">
                                            <img class="img-fluid" src="{{ asset('assets/img/blog/' . $next->image) }}" alt="{{ $next->title }}">
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="blog_right_sidebar">
                        <!-- Search -->
                        <aside class="single_sidebar_widget search_widget">
                            <form action="" method="GET">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="q" placeholder='Search Keyword'>
                                        <div class="input-group-append">
                                            <button class="btns" type="submit"><i class="ti-search"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn" type="submit">Search</button>
                            </form>
                        </aside>

                        <!-- Category -->
                        <aside class="single_sidebar_widget post_category_widget">
                            <h4 class="widget_title" style="color: #2d2d2d;">Categories</h4>
                            <ul class="list cat-list">
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="/blog" class="d-flex justify-content-between">
                                            <p>{{ $category->category_name }}</p>
                                            <span>({{ $category->blogs->count() }})</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>

                        <!-- Recent Posts -->
                        <aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title" style="color: #2d2d2d;">Recent Posts</h3>
                            @foreach ($recentBlogs as $recent)
                                <div class="media post_item">
                                    <img src="{{ asset('assets/img/blog/' . $recent->image) }}" alt="{{ $recent->title }}" style="width:80px;height:80px;object-fit:cover;">
                                    <div class="media-body">
                                        <a href="{{ route('blog.show', $recent->id) }}">
                                            <h3 style="color: #2d2d2d;">{{ Str::limit($recent->title, 30) }}</h3>
                                        </a>
                                        <p>{{ \Carbon\Carbon::parse($recent->post_date)->format('M d, Y') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
