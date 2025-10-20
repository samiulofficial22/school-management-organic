@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Parent</h2>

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
            <form action="{{ route('parents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Profile Image --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Profile Image</label>
                    <div class="d-flex align-items-center gap-3">
                        {{-- Default Image --}}
                        <img src="{{ asset('default-parent.png') }}" 
                             alt="Default Profile" 
                             class="img-thumbnail"
                             style="max-width: 100px;">

                        {{-- Upload New Image --}}
                        <div class="m-4">
                            <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <small class="text-muted">Upload image (optional)</small>
                        </div>
                    </div>

                    {{-- Preview New Image --}}
                    <div class="mt-3" id="preview-container" style="display:none;">
                        <p class="fw-bold mb-1">New Image Preview:</p>
                        <img id="preview" class="img-thumbnail" style="max-width: 100px;">
                    </div>
                </div>

                <hr>

                {{-- Basic Info --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" value="{{ old('dob') }}" class="form-control">
                    </div>
                </div>

                <hr>

                {{-- Additional Info --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text" name="occupation" value="{{ old('occupation') }}" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">National ID</label>
                        <input type="text" name="national_id" value="{{ old('national_id') }}" class="form-control">
                    </div>
                </div>

                {{-- Assign Children (Select2 Multiple) --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Assign Children (Students)</label>
                    <select name="students[]" class="form-select students-select" multiple="multiple">
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}">
                                {{ $student->user->name }} — Class {{ $student->classRoom->name ?? 'N/A' }} (Roll: {{ $student->roll }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
                </div>

                <div class="text-end">
                    <a href="{{ route('parents.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Parent</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS Image Preview --}}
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
