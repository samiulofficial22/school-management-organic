@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold">
        <i class="fas fa-edit text-warning"></i> Edit Section
    </h2>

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
            <form action="{{ route('sections.update', $section->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Section Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Section Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $section->name) }}" required>
                    </div>

                    {{-- Class --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Class</label>
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" 
                                    {{ old('class_id', $section->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- 🟢 Display current class info --}}
                        @if ($section->schoolClass)
                            <div class="mt-2 text-muted small">
                                <i class="fas fa-info-circle"></i>
                                This section currently belongs to 
                                <strong>Class {{ $section->schoolClass->name }}</strong>.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('sections.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-warning">Update Section</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
