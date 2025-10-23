@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Fun Facts</h4>
         <div class="mb-3">
        <a href="{{ route('admin.fun_facts.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.fun_facts.create') }}" class="btn btn-primary">+ Add Fun Fact</a>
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
                        <th>Number Value</th>
                        <th>Icon Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($funfacts as $index => $funfact)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $funfact->title }}</td>
                            <td>{{ $funfact->number_value }}</td>
                            <td class="text-center">
                                @if($funfact->icon_image)
                                    <img src="{{ asset('assets/img/gallery/' . $funfact->icon_image) }}" width="60" alt="icon" class="rounded">
                                @else
                                    <em>No Icon</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.fun_facts.edit', $funfact->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.fun_facts.destroy', $funfact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data fun fact.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
