@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>About Section</h4>
        <div class="mb-3">
    <a href="{{ route('admin.about.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.about.create') }}" class="btn btn-primary">+ Add About</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($abouts as $index => $about)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $about->title }}</td>
                            <td>{{ Str::limit($about->content, 60) }}</td>
                            <td class="text-center">
                                @if($about->image_url)
                                    <img src="{{ asset('assets/img/gallery/' . $about->image_url) }}" alt="Image" width="60" class="rounded">
                                @else
                                    <em>No Image</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.about.edit', $about->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.about.destroy', $about->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data tentang kami.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
