@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1 class="mb-4">Edit Student</h1>

  {{-- Validation Errors --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" value="{{ old('name', $student->user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
      @error('name') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    {{-- Email --}}
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email', $student->user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
      @error('email') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    {{-- Roll --}}
    <div class="form-group">
      <label>Roll</label>
      <input type="text" name="roll" value="{{ old('roll', $student->roll) }}" class="form-control @error('roll') is-invalid @enderror" required>
      @error('roll') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    {{-- Class --}}
    <div class="form-group">
      <label>Class</label>
      <select name="class_id" class="form-control @error('class_id') is-invalid @enderror" required>
        <option value="">Select Class</option>
        @foreach ($classes as $class)
          <option value="{{ $class->id }}" {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
            {{ $class->name }}
          </option>
        @endforeach
      </select>
      @error('class_id') <span class="text-danger">{{ $message }}</span> @enderror
    </div>

    {{-- Section --}}
    <div class="form-group">
      <label>Section</label>
      <input type="text" name="section" value="{{ old('section', $student->section) }}" class="form-control">
    </div>

    {{-- Phone --}}
    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" value="{{ old('phone', $student->user->phone) }}" class="form-control">
    </div>

    {{-- Address --}}
    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" value="{{ old('address', $student->user->address) }}" class="form-control">
    </div>

    {{-- DOB --}}
    <div class="form-group">
      <label>Date of Birth</label>
      <input type="date" name="dob" value="{{ old('dob', $student->user->dob) }}" class="form-control">
    </div>

    {{-- Gender --}}
    <div class="form-group">
      <label>Gender</label>
      <select name="gender" class="form-control">
        <option value="">Select Gender</option>
        <option value="male" {{ old('gender', $student->user->gender) == 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ old('gender', $student->user->gender) == 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ old('gender', $student->user->gender) == 'other' ? 'selected' : '' }}>Other</option>
      </select>
    </div>

    {{-- Guardian Info --}}
    <div class="form-group">
      <label>Guardian Name</label>
      <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" class="form-control">
    </div>

    <div class="form-group">
      <label>Guardian Phone</label>
      <input type="text" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" class="form-control">
    </div>

    {{-- Profile Image --}}
    <div class="form-group">
      <label>Profile Image</label>
      <input type="file" name="profile_image" class="form-control" id="profileImageInput" accept="image/*">
      <br>
      @if ($student->profile_image)
        <img id="previewImage" src="{{ asset('storage/' . $student->profile_image) }}" width="120" class="rounded shadow">
      @else
        <img id="previewImage" src="{{ asset('default-student.png') }}" width="120" class="rounded shadow">
      @endif
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
  </form>
</div>

<script>
  document.getElementById('profileImageInput').addEventListener('change', function(e) {
    const [file] = e.target.files;
    if (file) {
      document.getElementById('previewImage').src = URL.createObjectURL(file);
    }
  });
</script>
@endsection
