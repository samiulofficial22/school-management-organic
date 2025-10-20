@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Subject</h2>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Subject Name --}}
                <div class="mb-3">
                    <label class="form-label">Subject Name</label>
                    <input type="text" name="name" value="{{ old('name', $subject->name) }}" class="form-control" required>
                </div>

                {{-- Class --}}
                <div class="mb-3">
                    <label class="form-label">Class</label>
                    <select name="class_id" id="class_id" class="form-control" required>
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id', $subject->class_id) == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Section --}}
                <div class="mb-3">
                    <label class="form-label">Section</label>
                    <select name="section_id" id="section_id" class="form-control" required>
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" data-class="{{ $section->class_id }}"
                                {{ old('section_id', $subject->section_id) == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Teacher --}}
                <div class="mb-3">
                    <label class="form-label">Teacher</label>
                    <select name="teacher_id" class="form-control">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id', $subject->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name }} - {{ $teacher->subject_speciality }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="text-end">
                    <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS filter for sections --}}
<script>
document.getElementById('class_room_id').addEventListener('change', function() {
    const classId = this.value;
    const options = document.querySelectorAll('#section_id option');

    options.forEach(function(opt) {
        const optClass = opt.getAttribute('data-class');
        opt.style.display = (!classId || optClass === classId) ? '' : 'none';
    });

    const sel = document.getElementById('section_id');
    if (sel.selectedIndex >= 0) {
        const selectedOpt = sel.options[sel.selectedIndex];
        if (selectedOpt && selectedOpt.getAttribute('data-class') !== classId) {
            sel.value = '';
        }
    }
});
</script>
@endsection
