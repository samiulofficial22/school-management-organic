@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1>Edit Teacher</h1>

  {{-- Display Validation Errors --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Name --}}
    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" value="{{ old('name', $teacher->user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
      @error('name')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Email --}}
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" value="{{ old('email', $teacher->user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
      @error('email')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Phone --}}
    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" value="{{ old('phone', $teacher->user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
      @error('phone')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Address --}}
    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" value="{{ old('address', $teacher->user->address) }}" class="form-control @error('address') is-invalid @enderror">
      @error('address')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Date of Birth --}}
    <div class="form-group">
      <label>Date of Birth</label>
      <input type="date" name="dob" value="{{ old('dob', optional($teacher->user->dob)->format('Y-m-d')) }}" class="form-control @error('dob') is-invalid @enderror">
      @error('dob')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Gender --}}
    <div class="form-group">
      <label>Gender</label>
      <select name="gender" class="form-control @error('gender') is-invalid @enderror">
        <option value="">Select Gender</option>
        <option value="male" {{ old('gender', $teacher->user->gender) == 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ old('gender', $teacher->user->gender) == 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ old('gender', $teacher->user->gender) == 'other' ? 'selected' : '' }}>Other</option>
      </select>
      @error('gender')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>

    {{-- Subject Speciality --}}
    <div class="form-group">
      <label>Subject Speciality</label>
      <input type="text" name="subject_speciality" value="{{ old('subject_speciality', $teacher->subject_speciality) }}" class="form-control @error('subject_speciality') is-invalid @enderror" required>
      @error('subject_speciality')
        <span class="text-danger">{{ $message }}</span>
      @enderror
    </div>
    
     {{-- Profile Image --}}
    <div class="form-group">
      <label>Profile Image</label>
      <input type="file" name="profile_image" class="form-control" id="profileImageInput" accept="image/*">
      <br>
      {{-- Current Image Preview --}}
      @if ($teacher->profile_image)
        <img id="previewImage" src="{{ asset('storage/' . $teacher->profile_image) }}" width="120" class="rounded shadow">
      @else
        <img id="previewImage" src="{{ asset('default-avatar.png') }}" width="120" class="rounded shadow">
      @endif
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
  </form>
</div>


{{-- Image preview with JS --}}
<script>
  document.getElementById('profileImageInput').addEventListener('change', function(e) {
    const [file] = e.target.files;
    if (file) {
      document.getElementById('previewImage').src = URL.createObjectURL(file);
    }
  });
</script>
@endsection
