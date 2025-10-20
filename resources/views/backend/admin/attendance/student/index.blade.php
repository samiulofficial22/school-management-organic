@extends('layouts.admin')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center mb-3">
    <h1>🎓 Student Attendance</h1>
   <div>
        <a href="{{ route('student-attendance.report.class') }}" class="btn btn-info">
            <i class="fas fa-chart-bar"></i> View Report class 
        </a>
        <a href="{{ route('student-attendance.report.student') }}" class="btn btn-info">
            <i class="fas fa-chart-bar"></i> View Report single 
        </a>
        @if($students->count())
        <a href="{{ route('student-attendance.edit', ['date' => $date, 'class_id' => $classId, 'section' => $section]) }}" 
        class="btn btn-warning">
        ✏️ Edit Attendance
        </a>
        @endif
   </div>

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

        {{-- Class / Section / Date Filter --}}
        <form method="GET" action="{{ route('student-attendance.index') }}" class="mb-3">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <label class="fw-bold">Class:</label>
                <select name="class_id" id="class_id" class="form-control w-auto" required>
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>

                <label class="fw-bold">Section:</label>
                <select name="section" id="section" class="form-control w-auto" required>
                    <option value="">-- Select Section --</option>
                </select>

                <label class="fw-bold">Date:</label>
                <input type="date" name="date" class="form-control w-auto" value="{{ $date }}">

                <button class="btn btn-primary btn-sm">Load Students</button>
            </div>
        </form>

        @if($students->count())
        <form method="POST" action="{{ route('student-attendance.store') }}">
            @csrf
            <input type="hidden" name="class_id" value="{{ $classId }}">
            <input type="hidden" name="section" value="{{ $section }}">
            <input type="hidden" name="date" value="{{ $date }}">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox" id="selectAll"></th>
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
                            <td>
                                <input type="checkbox" name="selected_students[]" value="{{ $student->id }}" class="student-checkbox">
                            </td>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $student->roll }}</td>
                            <td>
                                <select name="attendance[{{ $student->id }}][status]" class="form-control form-select-sm" required>
                                    <option value="present" {{ ($attendanceToday->status ?? 'present') == 'present' ? 'selected':'' }}>✅ Present</option>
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
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </div>
        </form>
        @endif
    </div>
</div>

<script> 
    const classSelect = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section');

    async function loadSections(classId, selectedSection = null) {
        sectionSelect.innerHTML = '<option value="">-- Select Section --</option>';
        if(!classId) return;

        try {
            const res = await fetch(`/admin/get-sections/${classId}`);
            const data = await res.json();

            data.forEach(sec => {
                const opt = document.createElement('option');
                opt.value = sec;
                opt.text = sec;
                if (selectedSection && selectedSection === sec) {
                    opt.selected = true;
                }
                sectionSelect.appendChild(opt);
            });
        } catch(err) {
            console.error('Error fetching sections:', err);
        }
    }

    classSelect.addEventListener('change', () => loadSections(classSelect.value));

    // Load sections if class already selected (reload এর পর)
    @if($classId)
        loadSections({{ $classId }}, "{{ $section }}");
    @endif

    // Select all checkbox
    document.getElementById('selectAll').addEventListener('click', function() {
        let checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    }); 
</script>
@endsection
