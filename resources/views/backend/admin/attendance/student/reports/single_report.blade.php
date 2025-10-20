@extends('layouts.admin')

@section('content')
<h1>👨‍🎓 Student Attendance Report</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('student-attendance.report.student') }}" class="row g-3">

            {{-- Class --}}
            <div class="col-md-2">
                <label>Class</label>
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Section --}}
            <div class="col-md-2">
                <label>Section</label>
                <input type="text" name="section" value="{{ $section }}" class="form-control" placeholder="A/B/C" onchange="this.form.submit()">
            </div>

            {{-- Search by Name or Roll --}}
            <div class="col-md-3">
                <label>Search</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Enter name or roll" class="form-control" onchange="this.form.submit()">
            </div>

            {{-- Student dropdown --}}
            <div class="col-md-3">
                <label>Select Student</label>
                <select name="student_id" class="form-select">
                    <option value="">Select</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}" {{ $studentId == $s->id ? 'selected' : '' }}>
                            {{ $s->user->name }} (Roll: {{ $s->roll }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- From --}}
            <div class="col-md-2">
                <label>From</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>

            {{-- To --}}
            <div class="col-md-2">
                <label>To</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>

            <div class="col-md-2 align-self-end">
                <button class="btn btn-primary w-100">Generate</button>
            </div>
        </form>

        {{-- Report Section --}}
        @if($records->count())
            <hr>
            <h5>Report for {{ $student->user->name }} (Roll: {{ $student->roll }})</h5>

            @php
                $totalDays = $records->count();
                $presentCount = $records->where('status', 'present')->count();
                $absentCount = $records->where('status', 'absent')->count();
                $lateCount = $records->where('status', 'late')->count();
                $leaveCount = $records->where('status', 'leave')->count();
                $attendancePercent = $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 2) : 0;
            @endphp

            <table class="table table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $rec)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($rec->date)->format('d M Y') }}</td>
                            <td>
                                @switch($rec->status)
                                    @case('present') ✅ Present @break
                                    @case('absent') ❌ Absent @break
                                    @case('late') ⏰ Late @break
                                    @case('leave') 📝 Leave @break
                                @endswitch
                            </td>
                            <td>{{ $rec->remarks ?? '-' }}</td>
                        </tr>
                    @endforeach

                    {{-- ✅ Summary Row --}}
                    <tr class="table-info fw-bold">
                        <td colspan="3">
                            <div class="d-flex justify-content-between flex-wrap">
                                <span>Total Days: {{ $totalDays }}</span>
                                <span>Present: {{ $presentCount }}</span>
                                <span>Absent: {{ $absentCount }}</span>
                                <span>Late: {{ $lateCount }}</span>
                                <span>Leave: {{ $leaveCount }}</span>
                                <span>Attendance %: {{ $attendancePercent }}%</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        @elseif($studentId && !$records->count())
            <p class="text-muted mt-4">No attendance found for this student in selected date range.</p>
        @endif
    </div>
	
	@if($records->count())
		<div class="text-end mb-2">
			<a href="{{ route('student-attendance.report.download', [
				'student_id' => $studentId,
				'from' => $from,
				'to' => $to
			]) }}" class="btn btn-danger btn-sm" target="_blank">
				📄 Download PDF
			</a>
		</div>
	@endif
</div>
@endsection
