@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Student Details</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            {{-- Profile Image --}}
            @if($student->profile_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $student->profile_image) }}" 
                         alt="Profile Image" 
                         class="img-thumbnail" 
                         style="max-width: 150px;">
                </div>
            @else
                <div class="mb-3">
                    <img src="{{ asset('default-student.png') }}" 
                         alt="Default Profile Image" 
                         class="img-thumbnail" 
                         style="max-width: 150px;">
                </div>
            @endif

            {{-- Student Information --}}
            <h4>{{ $student->user->name }}</h4>
            <p><strong>Email:</strong> {{ $student->user->email }}</p>
            <p><strong>Phone:</strong> {{ $student->user->phone ?? 'N/A' }}</p>
            <p><strong>Roll:</strong> {{ $student->roll }}</p>
            <p><strong>Class:</strong> {{ $student->schoolClass->name ?? 'N/A' }}</p>
            <p><strong>Section:</strong> {{ $student->section ?? 'N/A' }}</p>
            <p><strong>Guardian Name:</strong> {{ $student->guardian_name ?? 'N/A' }}</p>
            <p><strong>Guardian Phone:</strong> {{ $student->guardian_phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $student->user->address ?? 'N/A' }}</p>
            <p><strong>Date of Birth:</strong> 
                {{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d M Y') : 'N/A' }}
            </p>
            <p><strong>Gender:</strong> {{ $student->user->gender ?? 'N/A' }}</p>
            <p><strong>Joined At:</strong> {{ $student->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
@endsection
