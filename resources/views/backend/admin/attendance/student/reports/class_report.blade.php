@extends('layouts.admin')

@section('content')
<h1>📊 Class-wise Attendance Report</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('student-attendance.report.class') }}" class="row g-3">
            <div class="col-md-3">
                <label>Class</label>
                <select name="class_id" class="form-select" required>
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label>Section</label>
                <input type="text" name="section" class="form-control" value="{{ $section }}" placeholder="A/B/C" required>
            </div>

            <div class="col-md-3">
                <label>From</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}">
            </div>

            <div class="col-md-3">
                <label>To</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}">
            </div>

            <div class="col-12 text-end">
                <button class="btn btn-primary mt-2">Generate Report</button>
            </div>
        </form>

        @if($students->count())
        <hr>
        <h5>Report for Class {{ $classId }}, Section {{ $section }}</h5>
        <table class="table table-bordered mt-3">
            <thead class="table-light">
                <tr>
                    <th>Student</th>
                    <th>Total Days</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Late</th>
                    <th>Leave</th>
                    <th>Attendance %</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    @php
                        $att = $student->studentAttendances;
                        $total = $att->count();
                        $present = $att->where('status', 'present')->count();
                        $absent = $att->where('status', 'absent')->count();
                        $late = $att->where('status', 'late')->count();
                        $leave = $att->where('status', 'leave')->count();
                        $percent = $total ? round(($present / $total) * 100, 2) : 0;
                    @endphp
                    <tr>
                        <td>{{ $student->user->name }}</td>
                        <td>{{ $total }}</td>
                        <td>{{ $present }}</td>
                        <td>{{ $absent }}</td>
                        <td>{{ $late }}</td>
                        <td>{{ $leave }}</td>
                        <td>{{ $percent }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
		@if($students->count())
			<div class="text-end mb-3">
				<a href="{{ route('student-attendance.report.class.download', [
					'class_id' => $classId,
					'section' => $section,
					'from' => $from,
					'to' => $to
				]) }}" class="btn btn-danger btn-sm" target="_blank">
					📄 Download PDF
				</a>
			</div>
		@endif
</div>
@endsection
