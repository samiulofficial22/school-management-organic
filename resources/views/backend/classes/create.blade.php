@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold">
        <i class="fas fa-plus-circle text-primary"></i> Add New Class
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

    {{-- Card Form --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('classes.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Class Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        id="name" 
                        value="{{ old('name') }}" 
                        class="form-control" 
                        placeholder="Enter class name (e.g., Class 01, Class 02)" 
                        required>
                </div>

                <div class="text-end">
                    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Create Class</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
