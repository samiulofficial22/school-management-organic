@extends('layouts.admin')

@section('content')
<div class="content-header">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <h1 class="m-0">👨‍🎓 Students</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">+ Add Student</a>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    
    <div class="row mb-3">
      <div class="col-md-8">
        <form action="{{ route('students.index') }}" method="GET" class="form-inline justify-content-between w-100">
          {{-- Class Filter --}}
          <select name="class_id" class="form-control " onchange="this.form.submit()">
            <option value="">Select Class</option>
            @foreach($classes as $class)
              <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                {{ $class->name }}
              </option>
            @endforeach
          </select>

          {{-- Search --}}
          <div>
            <input type="text" name="search" class="form-control me-2" placeholder="Search by name or roll"
                value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
          </div>
        </form>
      </div>

      <div class="col-md-4 d-flex justify-content-end align-items-center">
        Total Students: <strong class="ms-2">{{ $totalStudents }}</strong>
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
              <th>Name</th>
              <th>Roll</th>
              <th>Class</th>
              <th>Section</th>
              <th>Guardian</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          @foreach($students as $student)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $student->user->name }}</td>
              <td>{{ $student->roll }}</td>
              <td>{{ $student->schoolClass->name ?? '-' }}</td>
              <td>{{ $student->section ?? '-' }}</td>
              <td>{{ $student->guardian_name }} ({{ $student->guardian_phone }})</td>
              <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                  @csrf @method('DELETE')
                  <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info">
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
        <div class="mt-3">
           {{ $students->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
