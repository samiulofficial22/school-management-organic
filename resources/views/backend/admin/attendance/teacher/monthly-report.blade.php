@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>📆 Monthly Teacher Attendance</h1>
	<div class="d-flex gap-2">

			<a href="{{ route('teacher-attendance.report') }}" class="btn btn-secondary">
				<i class="fas fa-arrow-left"></i> Back to Daily Report
			</a>	
			<a href="{{ route('teacher-attendance.monthly.pdf', ['month' => $month, 'teacher_id' => $teacher_id]) }}" 
			class="btn btn-success">
				<i class="fas fa-file-pdf"></i> Download PDF
			</a>
		
	</div>
    
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('teacher-attendance.monthly') }}" class="mb-4 d-flex flex-wrap gap-2">
            <div>
                <label class="fw-bold">Select Month:</label>
                <input type="month" name="month" value="{{ $month }}" class="form-control">
            </div>

            <div>
                <label class="fw-bold">Select Teacher:</label>
                <select name="teacher_id" class="form-control">
                    <option value="">All Teachers</option>
                    @foreach($teachers as $t)
                       <option value="{{ $t->user_id }}" {{ $teacher_id == $t->user_id ? 'selected' : '' }}>
							{{ $t->user->name }}
						</option>
                    @endforeach
                </select>
            </div>

            <div class="align-self-end">
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Teacher</th>
                    <th>Status</th>
                    <th>Remarks</th>
                    <th>Taken By</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                    <td>{{ $attendance->user->name }}</td>
                    <td>{{ ucfirst($attendance->status) }}</td>
                    <td>{{ $attendance->remarks ?? '-' }}</td>
                    <td>{{ $attendance->takenBy?->name ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No records found for this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
