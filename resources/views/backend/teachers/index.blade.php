@extends('layouts.admin')

@section('content')
<div class="container-fluid">
 <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Teachers</h1>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary mb-3">+ Add Teacher</a>
 </div>

 <div class="d-flex justify-content-between align-items-center mb-3">
    {{-- Search --}}
    <form action="{{ route('teachers.index') }}" method="GET" class="form-inline mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name" value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <div class="d-flex justify-content-end mb-0">
        Total Teachers: <strong> {{ $teachers->total() }}</strong>
    </div>
 </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Profile Image</th>
            <th>Name</th>
            <th>Subject</th>
            <th>Phone</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach($teachers as $teacher)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              @if($teacher->profile_image)
                  <img src="{{ asset('storage/'.$teacher->profile_image) }}" alt="Profile" width="60" height="60" class="rounded-circle">
              @else
                  <img src="{{ asset('default-avatar.png') }}" alt="Profile" width="60" height="60" class="rounded-circle">
              @endif
            </td>
            <td>{{ $teacher->user->name }}</td>
            <td>{{ $teacher->subject_speciality }}</td>
            <td>{{ $teacher->user->phone ?? 'N/A' }}</td>
            <td>
              <a href="{{ route('teachers.edit', $teacher->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
              <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
              <a href="{{ route('teachers.show', $teacher->id) }}" class="btn btn-info btn-sm">
                <i class="fas fa-eye"></i> 
              </a>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      <div class="mt-3">{{ $teachers->links('pagination::bootstrap-4') }}</div>
    </div>
  </div>
</div>
@endsection
