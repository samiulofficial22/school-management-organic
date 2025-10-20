@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>📅 Teacher Attendance</h1>
    <a href="{{ route('teacher-attendance.report') }}" class="btn btn-info">
        <i class="fas fa-chart-bar"></i> View Report
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Success / Error Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Date Filter --}}
        <form method="GET" action="{{ route('teacher-attendance.index') }}" class="mb-3">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <label class="fw-bold">Select Date:</label>
                <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="form-control w-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
            </div>
        </form>

        {{-- Attendance Form --}}
        <form action="{{ route('teacher-attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ request('date', date('Y-m-d')) }}">
            <input type="hidden" name="type" value="teacher">
            <input type="hidden" name="taken_by" value="{{ auth()->id() }}">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
                        <th>Teacher Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <!--<th>Check-In</th>
                        <th>Check-Out</th>-->
						<th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teachers as $teacher)
                    <tr>
                        <td>
                            <input type="checkbox" name="selected_teachers[]" value="{{ $teacher->user_id }}" class="teacher-checkbox">
                        </td>
                        <td>{{ $teacher->user->name }}</td>
                        <td>{{ $teacher->user->email }}</td>
                        <td>
                            <select name="attendance[{{ $teacher->user_id }}][status]" class="form-control form-select-sm">
                                <option value="">Select</option>
                                <option value="present" {{ ($attendances[$teacher->user_id]['status'] ?? 'present') == 'present' ? 'selected' : '' }}>✅ Present</option>
                                <option value="absent" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'absent' ? 'selected' : '' }}>❌ Absent</option>
                                <option value="late" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'late' ? 'selected' : '' }}>⏰ Late</option>
                                <option value="leave" {{ ($attendances[$teacher->user_id]['status'] ?? '') == 'leave' ? 'selected' : '' }}>📝 Leave</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="attendance[{{ $teacher->user_id }}][remarks]" class="form-control form-control-sm" placeholder="Remarks (optional)" 
                            value="{{ $attendances[$teacher->user_id]['remarks'] ?? '' }}">
                        </td>
                        {{--<td>
                            <input type="time" name="attendance[{{ $teacher->user_id }}][check_in_time]" class="form-control form-control-sm"
                            value="{{ $attendances[$teacher->user_id]['check_in_time'] ?? '' }}">
                        </td>
                        <td>
                            <input type="time" name="attendance[{{ $teacher->user_id }}][check_out_time]" class="form-control form-control-sm"
                            value="{{ $attendances[$teacher->user_id]['check_out_time'] ?? '' }}">
                        </td>--}}
						<td>
							<a href="{{ route('teacher-attendance.edit', ['date' => request('date'), 'user_id' => $teacher->user_id]) }}" class="btn btn-sm btn-warning">
								<i class="fas fa-edit"></i> Edit
							</a>
						</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('selectAll').addEventListener('click', function() {
        let checkboxes = document.querySelectorAll('.teacher-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection
