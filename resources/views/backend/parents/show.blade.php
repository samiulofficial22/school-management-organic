@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Parent Details</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            {{-- Profile Image --}}
            @if($parent->profile_image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $parent->profile_image) }}" 
                         alt="Profile Image" 
                         class="img-thumbnail" 
                         style="max-width: 150px;">
                </div>
            @else
                <div class="mb-3">
                    <img src="{{ asset('default-parent.png') }}" 
                         alt="Default Profile Image" 
                         class="img-thumbnail" 
                         style="max-width: 150px;">
                </div>
            @endif

            {{-- Parent Basic Info --}}
            <h4>Name: {{ $parent->user->name }}</h4>
            <p><strong>Email:</strong> {{ $parent->user->email }}</p>
            <p><strong>Phone:</strong> {{ $parent->user->phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $parent->user->address ?? 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $parent->user->gender ?? 'N/A' }}</p>
            <p><strong>Date of Birth:</strong> 
                {{ $parent->user->dob ? $parent->user->dob->format('d M Y') : 'N/A' }}
            </p>

            {{-- Parent Additional Info --}}
            <p><strong>Occupation:</strong> {{ $parent->occupation ?? 'N/A' }}</p>
            <p><strong>National ID:</strong> {{ $parent->national_id ?? 'N/A' }}</p>
            <p><strong>Number of Children:</strong> {{ $parent->students->count() ?? 'N/A' }}</p>
            
            {{-- Associated Students --}}
            @if(isset($parent->students) && $parent->students->count() > 0)
                <div class="mt-3">
                    <h5>Children (Students)</h5>
                    <ul class="list-group">
                        @foreach($parent->students as $student)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $student->user->name ?? 'Unknown Student' }}
                                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="mt-3"><strong>Children:</strong> No students linked.</p>
            @endif

            <p class="mt-3"><strong>Joined At:</strong> {{ $parent->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('parents.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('parents.edit', $parent->id) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
@endsection
