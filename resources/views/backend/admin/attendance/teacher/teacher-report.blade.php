@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary">
        <i class="fas fa-chart-line"></i> Teacher Attendance Report
    </h1>
    <a href="{{ route('teacher-attendance.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Attendance
    </a>
</div>

<div class="d-flex justify-content-end align-items-center mb-3">
 
    <div class="d-flex gap-2">
        <a href="{{ route('teacher-attendance.monthly') }}" class="btn btn-success">
            <i class="fas fa-calendar-alt"></i> Monthly Report
        </a>
    </div>
</div>


<div class="card shadow-lg border-0">
    <div class="card-header">
        <h5 class="mb-0">📋 Daily Attendance Records</h5>
    </div>
    <div class="card-body">
        {{-- 🔍 Filter Form --}}
        <form method="GET" action="{{ route('teacher-attendance.report') }}" class="row g-3 mb-4 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Select Date:</label>
                <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Filter by Status:</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                    <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                    <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>Leave</option>
                </select>
            </div>
            <div class="col-md-5 text-end d-flex justify-content-end gap-2 align-items-center">
                <div class="p-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Apply Filter
                    </button>
                </div>
                <div class="p-2">
                    <a href="{{ route('teacher-attendance.report') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-sync"></i> Reset
                </a>
                </div>
                <div class="text-end ">
                    <a href="{{ route('teacher-attendance.report.pdf', request()->query()) }}" 
                    class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </a>
                </div>
            </div>
        </form>

        {{-- 📊 Summary --}}
        <div class="row text-center mb-4">
            <div class="col-md-3 mb-2">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body">
                        <h5>Present</h5>
                        <h2>{{ $summary['present'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-danger text-white shadow-sm">
                    <div class="card-body">
                        <h5>Absent</h5>
                        <h2>{{ $summary['absent'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body">
                        <h5>Late</h5>
                        <h2>{{ $summary['late'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-2">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body">
                        <h5>Leave</h5>
                        <h2>{{ $summary['leave'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- 📅 Attendance Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>#</th>
                        <th>Teacher Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Date</th>
                        <th>Taken By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $attendance)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $attendance->user->name }}</td>
                        <td>{{ $attendance->user->email }}</td>
                        <td class="text-center">
                            @if($attendance->status == 'present')
                                <span class="badge bg-success">Present</span>
                            @elseif($attendance->status == 'absent')
                                <span class="badge bg-danger">Absent</span>
                            @elseif($attendance->status == 'late')
                                <span class="badge bg-warning text-dark">Late</span>
                            @else
                                <span class="badge bg-info text-white">Leave</span>
                            @endif
                        </td>
                        <td>{{ $attendance->remarks ?? '-' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($attendance->date)->format('d M, Y') }}</td>
                        <td>{{ $attendance->takenBy?->name ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No attendance records found for this date.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-end mt-3">
            {{ $attendances->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
