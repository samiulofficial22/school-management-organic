@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Teacher Details</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            @if($teacher->profile_image)
                <div class="mb-3 ">
                    <img src="{{ asset('storage/' . $teacher->profile_image) }}" alt="Profile Image" class="img-thumbnail" style="max-width: 150px;">
                </div>
            @else
                <div class="mb-3 ">
                    <img src="{{ asset('default-avatar.png') }}" alt="Default Profile Image" class="img-thumbnail" style="max-width: 150px;">
                </div>
            @endif
            <h4>{{ $teacher->user->name }}</h4>
            <p><strong>Email:</strong> {{ $teacher->user->email }}</p>
            <p><strong>Phone:</strong> {{ $teacher->user->phone ?? 'N/A' }}</p>
            <p><strong>Employee ID:</strong> {{ $teacher->employee_id }}</p>
            <p><strong>Subject Speciality:</strong> {{ $teacher->subject_speciality }}</p>
            <p><strong>Joined At:</strong> {{ $teacher->created_at->format('d M Y') }}</p>
            <p><strong>Address:</strong> {{ $teacher->user->address ?? 'N/A' }}</p>
            <p><strong>Date of Birth:</strong>  {{ $teacher->user->dob ? \Carbon\Carbon::parse($teacher->user->dob)->format('d M Y') : 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $teacher->user->gender ?? 'N/A' }}</p>
        
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
@endsection
