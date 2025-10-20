@extends('layouts.admin')

@section('content')
<div class="container-fluid">
 <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Classes</h1>
    <a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">+ Add Class</a>
 </div>

 <div class="d-flex justify-content-between align-items-center mb-3">
    <form action="{{ route('classes.index') }}" method="GET" class="form-inline mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name" value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <div class="d-flex justify-content-end mb-0">
        Total Classes: <strong> {{ $classes->total() }}</strong>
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
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach($classes as $class)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $class->name }}</td>
            <td>
              <a href="{{ route('classes.edit', $class->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
              <form action="{{ route('classes.destroy', $class->id) }}" method="POST" class="d-inline">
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
      <div class="mt-3">{{ $classes->links('pagination::bootstrap-4') }}</div>
    </div>
  </div>
</div>
@endsection
