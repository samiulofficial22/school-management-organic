@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4"> Edit Parent</h2>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
             <form action="{{ isset($parent) ? route('parents.update', $parent->id) : route('parents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($parent))
                    @method('PUT')
                @endif

                {{-- Profile Image --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Profile Image</label>
                    <div class="d-flex align-items-center gap-3">
                        {{-- Current Image --}}
                        @if(isset($parent) && $parent->profile_image)
                            <img src="{{ asset('storage/' . $parent->profile_image) }}" class="img-thumbnail" style="max-width: 100px;">
                        @else
                            <img src="{{ asset('default-parent.png') }}" class="img-thumbnail" style="max-width: 100px;">
                        @endif

                        {{-- Upload New --}}
                        <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    </div>

                    {{-- Preview --}}
                    <div class="mt-2" id="preview-container" style="display:none;">
                        <p class="fw-bold mb-1">New Image Preview:</p>
                        <img id="preview" class="img-thumbnail" style="max-width: 100px;">
                    </div>
                </div>

                <hr>

                {{-- Basic Info --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $parent->user->name ?? '') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $parent->user->email ?? '') }}" class="form-control" required>
                    </div>

                    @if(!isset($parent))
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    @endif

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $parent->user->phone ?? '') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ old('address', $parent->user->address ?? '') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                            <option value="">Select</option>
                            <option value="male" {{ old('gender', $parent->user->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $parent->user->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $parent->user->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" value="{{ old('dob', isset($parent->user->dob) ? $parent->user->dob->format('Y-m-d') : '') }}" class="form-control">
                    </div>
                </div>

                <hr>

                {{-- Additional Info --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text" name="occupation" value="{{ old('occupation', $parent->occupation ?? '') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">National ID</label>
                        <input type="text" name="national_id" value="{{ old('national_id', $parent->national_id ?? '') }}" class="form-control">
                    </div>
                </div>

                {{-- Assign Children (Select2 Multiple) --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Assign Children (Students)</label>
                    <select name="students[]" class="form-select students-select" multiple="multiple">
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ in_array($student->id, old('students', isset($parent) ? $parent->students->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                {{ $student->user->name }} — Class {{ $student->classRoom->name ?? 'N/A' }} (Roll: {{ $student->roll }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
                </div>

                <div class="text-end">
                    <a href="{{ route('parents.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">{{ isset($parent) ? 'Update' : 'Save' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS Preview --}}
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const previewContainer = document.getElementById('preview-container');
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        previewContainer.style.display = 'block';
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('.students-select').select2({
        placeholder: "Select Students",
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
