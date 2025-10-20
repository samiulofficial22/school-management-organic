@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold">
        <i class="fas fa-plus-circle text-primary"></i> Add New Section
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
            <form action="{{ route('sections.store') }}" method="POST">
                @csrf

                <div class="row">
                    {{-- Class --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Class</label>
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id', $selectedClassId ?? '') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>    
                
                    {{-- Section Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Section Name</label>
                        <input  type="text" name="name" class="form-control text-uppercase" oninput="this.value = this.value.toUpperCase();"
                               value="{{ old('name') }}" placeholder="Enter Section Name (e.g. A, B, C)" required>
                    </div>
                    
                   

                    
                </div>

                <div class="text-end">
                    <a href="{{ route('sections.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Section</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
