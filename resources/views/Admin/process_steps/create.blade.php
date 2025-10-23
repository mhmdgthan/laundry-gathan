@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h4>Add Process Steps</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.process_steps.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Decscription</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon (gambar)</label>
                    <input type="file" name="icon_image" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Order_Number</label>
                    <input type="number" name="order_number" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.process_steps.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
