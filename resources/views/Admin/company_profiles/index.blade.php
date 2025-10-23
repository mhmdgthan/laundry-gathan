@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Company Profiles</h4>
         <div class="mb-3">
        <a href="{{ route('admin.company_profiles.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        <a href="{{ route('admin.company_profiles.create') }}" class="btn btn-primary">+ Add Profile</a>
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
                        <th>Name</th>
                        <th>Slogan</th>
                        <th>Description</th>
                        <th>Logo</th>
                        <th>Email</th>
                        <th>Phone</th>
                         <th>Footer_Text</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profiles as $index => $profile)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $profile->name }}</td>
                            <td>{{ $profile->slogan ?? '-' }}</td>
                            <td>{{ Str::limit($profile->description, 60) }}</td>
                            <td class="text-center">
                                @if($profile->logo)
                                    <img src="{{ asset('assets/img/logo/' . $profile->logo) }}" width="60" class="rounded" alt="Logo">
                                @else
                                    <em>No Logo</em>
                                @endif
                            </td>
                            <td>{{ $profile->email ?? '-' }}</td>
                            <td>{{ $profile->phone ?? '-' }}</td>
                             <td>{{ $profile->footer_text ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.company_profiles.edit', $profile->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.company_profiles.destroy', $profile->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data profil perusahaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
