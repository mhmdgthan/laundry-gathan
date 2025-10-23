@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Fun Fact</h4>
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

            <form action="{{ route('admin.fun_facts.update', $funfact->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $funfact->title }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Number Value</label>
                    <input type="number" name="number_value" class="form-control" value="{{ $funfact->number_value }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Icon</label><br>
                    @if($funfact->icon_image)
                       <img src="{{ asset('assets/img/gallery/' . $funfact->icon_image) }}" width="60" alt="icon" class="rounded">
                    @else
                        <em>No Icon Uploaded</em>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Icon (optional)</label>
                    <input type="file" name="icon_image" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.fun_facts.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
