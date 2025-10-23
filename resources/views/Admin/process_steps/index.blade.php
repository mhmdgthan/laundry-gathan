@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Process Steps</h4>
         <div class="mb-3">
        <a href="{{ route('admin.process_steps.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.process_steps.create') }}" class="btn btn-primary">+ Add Steps</a>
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
                        <th>Title</th>
                        <th>Decscription</th>
                        <th>Icon</th>
                        <th>Order_Number</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($steps as $index => $step)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $step->title }}</td>
                            <td>{{ Str::limit($step->description, 60) }}</td>
                            <td class="text-center">
                                @if($step->icon_image)
                                    <img src="{{ asset('assets/img/icon/'.$step->icon_image) }}" alt="Icon" width="50">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">{{ $step->order_number ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.process_steps.edit', $step->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.process_steps.destroy', $step->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data langkah proses.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
