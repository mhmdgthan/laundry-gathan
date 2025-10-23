@extends('layouts.admin')

@section('content')
<h1 class="mt-4 mb-4" style="color: #1a3a6e; font-weight: 600; padding-left: 10px;">Dashboard</h1>

<div class="container-fluid px-4">
    
    {{-- =================================== --}}
    {{-- BAGIAN 1: KARTU STATISTIK (12 Kartu dalam 4 Kolom) --}}
    {{-- =================================== --}}
    <div class="row">

        @php
            $stats = [
                ['title' => 'About Sections', 'count' => $aboutCount, 'icon' => 'fa-info-circle'],
                ['title' => 'Blogs', 'count' => $blogCount, 'icon' => 'fa-blog'],
                ['title' => 'Blog Categories', 'count' => $categoryCount, 'icon' => 'fa-folder-open'],
                ['title' => 'Company Profiles', 'count' => $companyCount, 'icon' => 'fa-building'],
                ['title' => 'Contacts', 'count' => $contactCount, 'icon' => 'fa-envelope'],
                ['title' => 'Fun Facts', 'count' => $funfactCount, 'icon' => 'fa-smile-beam'],
                ['title' => 'Hero Sections', 'count' => $heroCount, 'icon' => 'fa-photo-video'],
                ['title' => 'Mens', 'count' => $menCount, 'icon' => 'fa-users'],
                ['title' => 'Process Steps', 'count' => $processCount, 'icon' => 'fa-sync-alt'],
                ['title' => 'Services', 'count' => $serviceCount, 'icon' => 'fa-tools'],
                ['title' => 'Testimonials', 'count' => $testimonialCount, 'icon' => 'fa-comments'],
              
            ];
        @endphp

        @foreach ($stats as $stat)
        <div class="col-xl-3 col-md-6 col-sm-6 mb-4">
            <div class="card stat-card shadow-sm border-0">
                <div class="card-body">
                    <div class="stat-card-content">
                        <div class="stat-title">{{ $stat['title'] }}</div>
                        <div class="stat-count">{{ $stat['count'] }}</div>
                    </div>
                    <div class="stat-card-icon">
                        <i class="fas {{ $stat['icon'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
    <div class="row mt-4">
        
        {{-- Kolom Kiri: PESAN KONTAK TERBARU --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0" style="color: #1a3a6e; font-weight: 500;">Pesan Kontak Terbaru 📧</h5>
                </div>
                <div class="card-body p-0">
                    {{-- Menggunakan variabel $latestContacts dari Controller --}}
                    
                    @if (isset($latestContacts) && $latestContacts->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($latestContacts as $contact)
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-envelope me-3 text-primary"></i>
                                    <div class="flex-grow-1">
                                        <a href="{{ route('admin.contact.index') }}" class="text-dark text-decoration-none">
                                            <strong>{{ $contact->name }}</strong> 
                                        </a>
                                        <div class="text-muted small text-truncate">Subjek: {{ $contact->subject ?? 'Tanpa Subjek' }}</div>
                                    </div>
                                    <small class="text-secondary ms-3">{{ $contact->created_at->diffForHumans() }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-info text-center mb-0 m-3">
                            Belum ada Pesan Kontak yang masuk.
                        </div>
                    @endif
                </div>
                <div class="card-footer text-end bg-white">
                     <a href="{{ route('admin.contact.index') }}" class="btn btn-sm btn-outline-primary">Kelola Pesan Kontak</a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: 5 BLOG POST TERBARU --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0" style="color: #1a3a6e; font-weight: 500;">Post Blog Terbaru ✍️</h5>
                </div>
                <div class="card-body p-0">
                    {{-- Menggunakan variabel $latestBlogs dari Controller --}}
                    
                    @if (isset($latestBlogs) && $latestBlogs->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach ($latestBlogs as $blog)
                                <li class="list-group-item d-flex align-items-center">
                                    <i class="fas fa-file-alt me-3 text-info"></i>
                                    <div class="flex-grow-1">
                                        <a href="#" class="text-dark text-decoration-none">
                                            <strong>{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</strong>
                                        </a>
                                        <div class="text-muted small">
                                            Kategori: {{ $blog->category->category_name ?? 'Tidak Ada' }}
                                        </div>
                                    </div>
                                    <small class="text-secondary ms-3">{{ $blog->created_at->diffForHumans() }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-warning text-center mb-0 m-3">
                            Belum ada Blog Post yang dipublikasikan.
                        </div>
                    @endif
                </div>
                 <div class="card-footer text-end bg-white">
                     <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Blog</a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection