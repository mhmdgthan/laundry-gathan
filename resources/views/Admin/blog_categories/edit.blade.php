@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Blog Category: {{ $category->category_name }}</h4>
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
            <form action="{{ route('admin.blog_categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" class="form-control" value="{{ old('category_name', $category->category_name) }}" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Category</button>
                <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection