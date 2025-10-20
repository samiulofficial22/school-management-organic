@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Page Title --}}
    <h2 class="mb-4 fw-bold">
        <i class="fas fa-edit text-warning"></i> Edit Class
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

    {{-- Edit Form --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('classes.update', $class->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    {{-- Class Name --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Class Name</label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $class->name) }}" 
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Enter class name" required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="text-end">
                    <a href="{{ route('classes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update Class
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
