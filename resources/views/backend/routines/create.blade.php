@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Add Class Routine</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Step 1: Class Selection --}}
    <form method="GET" action="{{ route('routines.create') }}" class="mb-4">
        <div class="mb-3">
            <label>Select Class</label>
            <select name="class_id" class="form-control" onchange="this.form.submit()">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- Step 2: Routine Form --}}
    @if($selectedClassId)
    <form action="{{ route('routines.store') }}" method="POST">
        @csrf

        <input type="hidden" name="class_id" value="{{ $selectedClassId }}">

        {{-- Section --}}
        <div class="mb-3">
            <label>Section</label>
            <select name="section_id" class="form-control" required>
                <option value="">Select Section</option>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Subject --}}
        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                <option value="">Select Subject</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Teacher --}}
        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" required>
                <option value="">Select Teacher</option>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->user->name }} -  ( {{ $teacher->subject_speciality ?? '-' }} )</option>
                @endforeach
            </select>
        </div>

        {{-- Day --}}
        <div class="mb-3">
            <label>Day</label>
            <select name="day" class="form-control" required>
                @foreach($days as $day)
                    <option value="{{ $day }}">{{ $day }}</option>
                @endforeach
            </select>
        </div>

        {{-- Time --}}
        <div class="row mb-3">
            <div class="col">
                <label>Start Time</label>
                <input type="time" name="start_time" class="form-control" required>
            </div>
            <div class="col">
                <label>End Time</label>
                <input type="time" name="end_time" class="form-control" required>
            </div>
        </div>

        {{-- Room --}}
        <div class="mb-3">
            <label>Room No (optional)</label>
            <input type="text" name="room_no" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Save Routine</button>
        <a href="{{ route('routines.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
    @endif
</div>
@endsection
