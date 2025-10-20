@extends('layouts.admin')

@section('content')
<div class="container-fluid">
 <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Parents</h1>
    <a href="{{ route('parents.create') }}" class="btn btn-primary mb-3">+ Add Parent</a>
 </div>

 <div class="d-flex justify-content-between align-items-center mb-3">
    {{-- Search --}}
    <form action="{{ route('parents.index') }}" method="GET" class="form-inline mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <div class="d-flex justify-content-end mb-0">
        Total Parents: <strong> {{ $parents->total() }}</strong>
    </div>
 </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th>Profile</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Child (Student)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        @forelse($parents as $parent)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              @if($parent->profile_image)
                <img src="{{ asset('storage/' . $parent->profile_image) }}" alt="Profile Image" class="img-thumbnail" style="max-width: 50px;">
              @else
                <img src="{{ asset('default-parent.png') }}" alt="Default Profile Image" class="img-thumbnail" style="max-width: 50px;">
              @endif
            </td>
            <td>{{ $parent->user->name }}</td>
            <td>{{ $parent->user->email }}</td>
            <td>{{ $parent->user->phone }}</td>
            <td>
              @if($parent->students->count())
                  {{ $parent->students->pluck('user.name')->implode(', ') }}
              @else
                  <span class="text-muted">No child assigned</span>
              @endif
            </td>
            <td>
              <a href="{{ route('parents.edit', $parent->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
              <form action="{{ route('parents.destroy', $parent->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
              <a href="{{ route('parents.show', $parent->id) }}" class="btn btn-info btn-sm">
                <i class="fas fa-eye"></i> 
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center">No parents found</td>
          </tr>
        @endforelse
        </tbody>
      </table>
      <div class="mt-3">{{ $parents->links('pagination::bootstrap-4') }}</div>
    </div>
  </div>
</div>
@endsection
