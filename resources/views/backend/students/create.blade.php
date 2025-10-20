@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1>Add New Student</h1>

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

  <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Name --}}
    <div class="form-group mb-3">
      <label><strong>Name</strong></label>
      <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
      @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Email --}}
    <div class="form-group mb-3">
      <label><strong>Email</strong></label>
      <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
      @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Password --}}
    <div class="form-group mb-3">
      <label><strong>Password</strong></label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
      @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Phone --}}
    <div class="form-group mb-3">
      <label><strong>Phone</strong></label>
      <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
      @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Address --}}
    <div class="form-group mb-3">
      <label><strong>Address</strong></label>
      <input type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror">
      @error('address') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Gender --}}
    <div class="form-group mb-3">
      <label><strong>Gender</strong></label>
      <select name="gender" class="form-control @error('gender') is-invalid @enderror">
        <option value="">Select Gender</option>
        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
      </select>
      @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Date of Birth --}}
    <div class="form-group mb-3">
      <label><strong>Date of Birth</strong></label>
      <input type="date" name="dob" value="{{ old('dob') }}" class="form-control @error('dob') is-invalid @enderror">
      @error('dob') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Class --}}
    <div class="form-group mb-3">
      <label><strong>Class</strong></label>
      <select name="class_id" class="form-control @error('class_id') is-invalid @enderror" required>
        <option value="">Select Class</option>
        @foreach ($classes as $class)
          <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
            {{ $class->name }}
          </option>
        @endforeach
      </select>
      @error('class_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Section --}}
    <div class="form-group mb-3">
      <label><strong>Section</strong></label>
      <input type="text" name="section" value="{{ old('section') }}" class="form-control @error('section') is-invalid @enderror">
      @error('section') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Roll --}}
    <div class="form-group mb-3">
      <label><strong>Roll</strong></label>
      <input type="text" name="roll" value="{{ old('roll') }}" class="form-control @error('roll') is-invalid @enderror" required>
      @error('roll') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Guardian Name --}}
    <div class="form-group mb-3">
      <label><strong>Guardian Name</strong></label>
      <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" class="form-control @error('guardian_name') is-invalid @enderror">
      @error('guardian_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Guardian Phone --}}
    <div class="form-group mb-3">
      <label><strong>Guardian Phone</strong></label>
      <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}" class="form-control @error('guardian_phone') is-invalid @enderror">
      @error('guardian_phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- Profile Image --}}
    <div class="form-group mb-4">
      <label><strong>Profile Image</strong></label>
      <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
      @error('profile_image') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <button type="submit" class="btn btn-success">Save Student</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
