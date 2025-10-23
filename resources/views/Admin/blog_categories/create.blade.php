@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Add New Blog Category</h4>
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

            {{-- Pastikan route ini sudah didefinisikan --}}
            <form action="{{ route('admin.blog_categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" class="form-control" placeholder="e.g., Travel, Technology" value="{{ old('category_name') }}" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Save Category</button>
                <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection