@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit User</h4>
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

            <form action="{{ route('admin.mens.update', $men->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $men->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $men->email }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Password (optional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="admin" {{ $men->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="author" {{ $men->role == 'author' ? 'selected' : '' }}>Author</option>
                        <option value="user" {{ $men->role == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" {{ $men->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="published" {{ $men->status == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Photo</label><br>
                    @if($men->photo_url)
                        <img src="{{ asset('assets/img/gallery/' . $men->photo_url) }}" width="100" class="rounded mb-2">
                    @else
                        <em>No Photo</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Photo (optional)</label>
                    <input type="file" name="photo_url" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.mens.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
