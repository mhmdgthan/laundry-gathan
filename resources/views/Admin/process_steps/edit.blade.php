@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Edit Process Steps</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.process_steps.update', $step->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $step->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Decscription</label>
                    <textarea name="description" class="form-control" rows="4">{{ $step->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon (gambar)</label>
                    @if($step->icon_image)
                        <div class="mb-2">
   <img src="{{ asset('assets/img/icon/'.$step->icon_image) }}" alt="Icon" width="50">
                        </div>
                    @endif
                    <input type="file" name="icon_image" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Order_Number</label>
                    <input type="number" name="order_number" value="{{ $step->order_number }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.process_steps.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
