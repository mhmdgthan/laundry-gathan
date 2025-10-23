@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Hero Sections</h4>
         <div class="mb-3">
        <a href="{{ route('admin.hero_sections.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.hero_sections.create') }}" class="btn btn-primary">+ Add Hero</a>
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
                        <th>Subtitle</th>
                        <th>Button</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($heroes as $index => $hero)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $hero->title }}</td>
                            <td>{{ Str::limit($hero->subtitle, 60) ?? '-' }}</td>
                            <td class="text-center">
                                @if($hero->button_text)
                                    <a href="{{ $hero->button_link }}" target="_blank" class="btn btn-sm btn-outline-info">{{ $hero->button_text }}</a>
                                @else
                                    <em>No Button</em>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($hero->image_url)
                                    <img src="{{ asset('assets/img/hero/' . $hero->image_url) }}" alt="Image" width="80" class="rounded">
                                @else
                                    <em>No Image</em>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.hero_sections.edit', $hero->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.hero_sections.destroy', $hero->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data hero section.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
