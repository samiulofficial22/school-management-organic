@extends('layouts.admin')

@section('content')
<div class="content-header">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <h1 class="m-0">🏫 Sections</h1>
    <a href="{{ route('sections.create') }}" class="btn btn-primary mb-3">+ Add Section</a>
  </div>
</div>

<section class="content">
  <div class="container-fluid">

    {{-- Search & Total --}}
    <div class="row mb-3">
      <div class="col-md-6">
        <form action="{{ route('sections.index') }}" method="GET" class="form-inline">
          <div class="input-group">
            <input 
              type="text" 
              name="search" 
              class="form-control" 
              placeholder="Search by section or class" 
              value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </form>
      </div>
      <div class="col-md-6 text-end">
        <strong>Total Sections:</strong> {{ $totalSections }}
      </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
      </div>
    @endif

    {{-- Sections Table --}}
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Class</th>
              <th>Sections</th>
            </tr>
          </thead>
          <tbody>
            @forelse($classes as $class)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="fw-bold">{{ $class->name }}</td>
                <td>
                  @if($class->sections->count() > 0)
                    @foreach($class->sections as $section)
                      <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-1">
                        <span>{{ $section->name }}</span>
                        <div>
                          <a href="{{ route('sections.edit', $section->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                          </a>
                          <form action="{{ route('sections.destroy', $section->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                              <i class="fas fa-trash"></i>
                            </button>
                          </form>
                        </div>
                      </div>
                    @endforeach
                  @else
                    <span class="text-muted">No sections added yet.</span>
                  @endif

                  {{-- Add new section under this class --}}
                  <a href="{{ route('sections.create', ['class_id' => $class->id]) }}" class="btn btn-sm btn-success mt-2">
                    <i class="fas fa-plus"></i> Add Section
                  </a>
                   
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="text-center text-muted">
                  <i class="fas fa-info-circle me-1"></i> No classes found.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-3">
          {{ $classes->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
