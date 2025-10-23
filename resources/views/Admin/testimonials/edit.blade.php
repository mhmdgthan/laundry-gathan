@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Testimonial</h4>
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

            <form action="{{ route('admin.testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ $testimonial->customer_name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Customer Title</label>
                    <input type="text" name="customer_title" class="form-control" value="{{ $testimonial->customer_title }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="5" required>{{ $testimonial->message }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Photo</label><br>
                    @if($testimonial->photo_url)
                        <img src="{{ asset('assets/img/gallery/' . $testimonial->photo_url) }}" width="120" class="rounded mb-2">
                    @else
                        <em>No photo uploaded</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Photo (optional)</label>
                    <input type="file" name="photo_url" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
