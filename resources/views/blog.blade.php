@extends('layouts.main')

@section('content')
<main>
    <!-- Hero Start -->
    <div class="slider-area2 section-bg2 hero-overly" data-background="assets/img/hero/hero2.png">
        <div class="slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap hero-cap2">
                            <h2>Blog</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <!-- Kolom kiri: daftar blog -->
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div id="blog-container" class="blog_left_sidebar">
                        @foreach ($categories as $category)
                            <div class="category-section mb-5" data-category="{{ $category->id }}">
                                <h3 class="mb-4">{{ $category->category_name }}</h3>

                                @forelse ($category->blogs as $blog)
                                    <article class="blog_item">
                                        <div class="blog_item_img">
                                            <img class="card-img rounded-0"
                                                 src="{{ asset('assets/img/blog/' . $blog->image) }}"
                                                 alt="{{ $blog->title }}">
                                            <a href="#" class="blog_item_date">
                                                <h3>{{ \Carbon\Carbon::parse($blog->post_date)->format('d') }}</h3>
                                                <p>{{ \Carbon\Carbon::parse($blog->post_date)->format('M') }}</p>
                                            </a>
                                        </div>

                                        <div class="blog_details">
                                            <a class="d-inline-block" href="{{ route('blog.show', $blog->id) }}">
                                                <h2>{{ $blog->title }}</h2>
                                            </a>
                                           
                                            <ul class="blog-info-link">
                                                <li><i class="fa fa-user"></i> {{ $blog->author }}</li>
                                                <li><i class="fa fa-tags"></i> {{ $category->category_name }}</li>
                                            </ul>
                                          
                                        </div>
                                    </article>
                                @empty
                                    <p>No posts in this category yet.</p>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kolom kanan: sidebar kategori -->
                <div class="col-lg-4">
                    <div class="blog_right_sidebar">
                        <aside class="single_sidebar_widget post_category_widget">
                            <h4 class="widget_title" style="color: #2d2d2d;">Categories</h4>
                            <ul class="list cat-list">
                                <li>
                                    <a href="#" class="category-filter d-flex justify-content-between align-items-center active" data-category="all">
                                        <p>All</p>
                                        <span>({{ $categories->sum(fn($c) => $c->blogs->count()) }})</span>
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="#" class="category-filter d-flex justify-content-between align-items-center" data-category="{{ $category->id }}">
                                            <p>{{ $category->category_name }}</p>
                                            <span>({{ $category->blogs->count() }})</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JS filter dinamis kategori -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.category-filter');
            const sections = document.querySelectorAll('.category-section');

            buttons.forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();

                    // ubah aktif
                    buttons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const selected = this.dataset.category;

                    sections.forEach(section => {
                        if (selected === 'all' || section.dataset.category === selected) {
                            section.style.display = 'block';
                        } else {
                            section.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

    <style>
        .category-filter.active p {
            font-weight: bold;
            color: #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
@endsection
