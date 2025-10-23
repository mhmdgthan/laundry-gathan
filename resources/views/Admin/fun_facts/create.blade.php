@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0">Add Fun Fact</h4>
            <a href="{{ route('admin.fun_facts.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.fun_facts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Number Value</label>
                    <input type="number" name="number_value" class="form-control" placeholder="Enter number value" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon Image (optional)</label>
                    <input type="file" name="icon_image" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary px-4">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
