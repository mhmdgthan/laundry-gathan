@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Blog Post</h4>
    <div class="card shadow-sm">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $blog->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5">{{ $blog->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    @if($blog->image)
                        <img src="{{ asset('assets/img/blog/' . $blog->image) }}" width="150" class="rounded mb-2">
                    @else
                        <em>No image uploaded</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Image (optional)</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Post Date</label>
                        <input type="date" name="post_date" value="{{ $blog->post_date }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" value="{{ $blog->author }}" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category ID (optional)</label>
                    <input type="number" name="category_id" value="{{ $blog->category_id }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
