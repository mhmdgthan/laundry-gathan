@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Testimonials</h4>
         <div class="mb-3">
        <a href="{{ route('admin.testimonials.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">+ Add Testimonial</a>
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
                        <th>Customer Name</th>
                        <th>Customer Title</th>
                        <th>Message</th>
                        <th>Photo</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $index => $testimonial)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $testimonial->customer_name }}</td>
                            <td>{{ $testimonial->customer_title ?? '-' }}</td>
                            <td>{{ Str::limit($testimonial->message, 60) }}</td>
                            <td class="text-center">
                                @if($testimonial->photo_url)
                                    <img src="{{ asset('assets/img/gallery/' . $testimonial->photo_url) }}" width="60" class="rounded">
                                @else
                                    <em>No Photo</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data testimonial.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
