@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="mb-3"></h2>
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1>📅 Class Routine</h1>
		<a href="{{ route('routines.create') }}" class="btn btn-primary mb-3">+ Add Routine</a>
	</div>

    {{-- Filter --}}
    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <select name="class_id" class="form-control" onchange="this.form.submit()">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Class</th>
                <th>Section</th>
                <th>Subject</th>
                <th>Teacher</th>
                <th>Room</th>
				<th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($routines as $routine)
                <tr>
                    <td>{{ $routine->day }}</td>
                    <td>{{ date('h:i A', strtotime($routine->start_time)) }} - {{ date('h:i A', strtotime($routine->end_time)) }}</td>
                    <td>{{ $routine->classRoom->name ?? '-' }}</td>
                    <td>{{ $routine->section->name ?? '-' }}</td>
                    <td>{{ $routine->subject->name ?? '-' }}</td>
                    <td>{{ $routine->teacher->user->name ?? '-' }} - <span class="text-success"> ( {{ $routine->teacher->subject_speciality ?? '-' }} )</span></td>
                    <td>{{ $routine->room_no ?? '-' }}</td>
					<td>
						<a href="{{ route('routines.edit', $routine->id) }}" class="btn btn-sm btn-warning">Edit</a>
						<form action="{{ route('routines.destroy', $routine->id) }}" method="POST" class="d-inline"
							  onsubmit="return confirm('Are you sure you want to delete this routine?');">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-sm btn-danger">Delete</button>
						</form>
					</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No routines found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
