@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Blogs Post</h4>
         <div class="mb-3">
        <a href="{{ route('admin.blogs.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">+ Add Blogs</a>
</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                  <tr class="text-center">
                        <th>No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Post Date</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $index => $blog)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ Str::limit($blog->description, 80) }}</td>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset('assets/img/blog/' . $blog->image) }}" width="100" class="rounded">
                                @else
                                    <em>No Image</em>
                                @endif
                            </td>
                            <td>{{ $blog->post_date ?? '-' }}</td>
                            <td> {{ $blog->category_id ?? '_' }}</td>
                            <td>{{ $blog->author ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No blog posts available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
