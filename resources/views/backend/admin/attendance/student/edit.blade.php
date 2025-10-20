@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>✏️ Edit Student Attendance ({{ $date }})</h1>
    <a href="{{ route('student-attendance.index', ['class_id' => $classId, 'section' => $section, 'date' => $date]) }}" class="btn btn-secondary">
        ← Back
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($students->count())
        <form method="POST" action="{{ route('student-attendance.update', $date) }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="section" value="{{ $section }}">

            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Student Name</th>
                        <th>Roll</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        @php
                            $attendanceToday = $student->studentAttendances->first();
                        @endphp
                        <tr>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $student->roll }}</td>
                            <td>
                                <select name="attendance[{{ $student->id }}][status]" class="form-control form-select-sm" required>
                                    <option value="present" {{ ($attendanceToday->status ?? '')=='present' ? 'selected':'' }}>✅ Present</option>
                                    <option value="absent" {{ ($attendanceToday->status ?? '')=='absent' ? 'selected':'' }}>❌ Absent</option>
                                    <option value="late" {{ ($attendanceToday->status ?? '')=='late' ? 'selected':'' }}>⏰ Late</option>
                                    <option value="leave" {{ ($attendanceToday->status ?? '')=='leave' ? 'selected':'' }}>📝 Leave</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="attendance[{{ $student->id }}][remarks]" class="form-control form-control-sm" placeholder="Optional" value="{{ $attendanceToday->remarks ?? '' }}">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">
                    💾 Update Attendance
                </button>
            </div>
        </form>
        @else
            <p class="text-muted text-center">No students found for this class & section.</p>
        @endif
    </div>
</div>
@endsection
