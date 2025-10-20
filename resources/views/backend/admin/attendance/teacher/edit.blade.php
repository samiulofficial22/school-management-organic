@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>✏️ Edit Teacher Attendance ({{ $date }})</h1>
    <a href="{{ route('teacher-attendance.report') }}" class="btn btn-info">
        <i class="fas fa-chart-bar"></i> View Report
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('teacher-attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="type" value="teacher">
            <input type="hidden" name="taken_by" value="{{ auth()->id() }}">

            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Teacher</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>
                            <input type="checkbox" name="selected_teachers[]" value="{{ $teacher->user_id }}" checked>
                        </td>
                        <td>{{ $teacher->user->name }}</td>
                        <td>{{ $teacher->user->email }}</td>
                        <td>
                            <select name="attendance[{{ $teacher->user_id }}][status]" class="form-control form-control-sm">
                                <option value="">Select</option>
                                <option value="present" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'present' ? 'selected' : '' }}>✅ Present</option>
                                <option value="absent" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'absent' ? 'selected' : '' }}>❌ Absent</option>
                                <option value="late" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'late' ? 'selected' : '' }}>⏰ Late</option>
                                <option value="leave" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'leave' ? 'selected' : '' }}>📝 Leave</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="attendance[{{ $teacher->user_id }}][remarks]" class="form-control form-control-sm"
                            value="{{ $attendances[$teacher->user_id]['remarks'] ?? '' }}">
                        </td>
                        <td>
                            <input type="time" name="attendance[{{ $teacher->user_id }}][check_in_time]" class="form-control form-control-sm"
                            value="{{ $attendances[$teacher->user_id]['check_in_time'] ?? '' }}">
                        </td>
                        <td>
                            <input type="time" name="attendance[{{ $teacher->user_id }}][check_out_time]" class="form-control form-control-sm"
                            value="{{ $attendances[$teacher->user_id]['check_out_time'] ?? '' }}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Update Attendance
                </button>
                <a href="{{ route('teacher-attendance.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
