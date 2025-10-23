@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Add Testimonial</h4>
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

            <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Enter customer name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Customer Title</label>
                    <input type="text" name="customer_title" class="form-control" placeholder="Enter customer title (optional)">
                </div>

                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Enter testimonial message" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo (optional)</label>
                    <input type="file" name="photo_url" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
