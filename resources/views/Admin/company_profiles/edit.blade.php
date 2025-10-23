@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Company Profile</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.company_profiles.update', $profile->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Company Name</label>
                    <input type="text" name="name" value="{{ $profile->name }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Slogan</label>
                    <input type="text" name="slogan" value="{{ $profile->slogan }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $profile->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ $profile->address }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" value="{{ $profile->phone }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ $profile->email }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Footer Text</label>
                    <textarea name="footer_text" class="form-control" rows="2">{{ $profile->footer_text }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Logo</label><br>
                    @if($profile->logo)
                        <img src="{{ asset('assets/img/logo/' . $profile->logo) }}" width="100" class="rounded mb-2">
                    @else
                        <em>No logo uploaded</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Logo (optional)</label>
                    <input type="file" name="logo" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.company_profiles.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
