@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>User Management</h4>
         <div class="mb-3">
        <a href="{{ route('admin.mens.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.mens.create') }}" class="btn btn-primary">+ Add User</a>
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
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Photo</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mens as $index => $men)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $men->name }}</td>
                            <td>{{ $men->email }}</td>
                            <td>{{ ucfirst($men->role) }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $men->status == 'published' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($men->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($men->photo_url)
                                    <img src="{{ asset('assets/img/gallery/' . $men->photo_url) }}" width="60" class="rounded">
                                @else
                                    <em>No Photo</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.mens.edit', $men->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.mens.destroy', $men->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
