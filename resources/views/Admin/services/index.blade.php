@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Services</h4>
         <div class="mb-3">
        <a href="{{ route('admin.services.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ Add Service</a>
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
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Content</th>
                        <th>Thumbnail</th>
                        <th>Author ID</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $index => $service)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $service->name }}</td>
                            <td>{{ $service->slug }}</td>
                            <td>{{ Str::limit($service->content, 60) }}</td>
                            <td class="text-center">
                                @if($service->thumbnail)
                                    <img src="{{ asset('assets/img/gallery/' . $service->thumbnail) }}" width="60" class="rounded">
                                @else
                                    <em>No Image</em>
                                @endif
                            </td>
                            <td class="text-center">{{ $service->author_id ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
