@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Service</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="5">{{ $service->content }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Thumbnail</label><br>
                    @if($service->thumbnail)
                        <img src="{{ asset('assets/img/gallery/' . $service->thumbnail) }}" width="120" class="rounded mb-2">
                    @else
                        <em>No image uploaded</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Thumbnail (optional)</label>
                    <input type="file" name="thumbnail" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
