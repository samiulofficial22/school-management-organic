@extends('layouts.admin')

@section('content')
<div class="content-header">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <h1 class="m-0">📚 Subjects by Class</h1>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary mb-3">+ Add Subject</a>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    {{-- Search --}}
    <div class="row mb-3">
      <div class="col-md-6">
        <form action="{{ route('subjects.index') }}" method="GET" class="form-inline">
          <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name or class" value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
          </div>
        </form>
      </div>
      <div class="col-md-6 text-end">
        <p class="mb-0">Total Subjects: <strong>{{ $totalSubjects }}</strong></p>
      </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Grouped Table --}}
    @forelse($subjects as $className => $classSubjects)
      <div class="card mb-4">
        <div class="card-header bg-primary text-white fw-bold">
          <i class="fas fa-chalkboard"></i> {{ $className ?? 'No Class Assigned' }}
        </div>
        <div class="card-body p-0">
          <table class="table table-bordered table-hover mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Subject Name</th>
                <th>Section</th>
                <th>Teacher</th>
                <th width="120">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($classSubjects as $subject)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $subject->name }}</td>
                  <td>{{ $subject->section->name ?? '-' }}</td>
                  <td>{{ $subject->teacher->user->name ?? '-' }} - <span class="text-success">( {{ $subject->teacher->subject_speciality ?? '-' }} )</span></td>
                  <td>
                    <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    @empty
      <div class="alert alert-info text-center">No subjects found.</div>
    @endforelse
  </div>
</section>
@endsection
