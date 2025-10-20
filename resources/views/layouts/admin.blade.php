<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>School Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- AdminLTE CSS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

  {{-- Font Awesome --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  {{-- Google Font --}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

  <!-- In your layout <head> -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


  
  
  <style>
      .brand-link { font-weight: bold; }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  {{-- Navbar --}}
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        {{-- Username --}}
        <a class="nav-link" href="{{ route('profile.edit') }}">
          {{ Auth::user()->name ?? 'N/A' }}
      </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('logout') }}" class="nav-link text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           <i class="fas fa-sign-out-alt"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
      </li>
    </ul>
  </nav>

  {{-- Sidebar --}}
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
      🎓 <span class="brand-text">School Admin</span>
    </a>

    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('students.index') }}" class="nav-link">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Students</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('teachers.index') }}" class="nav-link">
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
              <p>Teachers</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('parents.index') }}" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Parents</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('classes.index') }}" class="nav-link">
              <i class="nav-icon fas fa-school"></i>
              <p>Classes</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('sections.index') }}" class="nav-link">
              <i class="nav-icon fas fa-th-large"></i>
              <p>Sections</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('subjects.index') }}" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>Subjects</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('routines.index') }}" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Class Routines</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('teacher-attendance.index') }}" class="nav-link">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Teacher Attendance</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('student-attendance.index') }}" class="nav-link">
              <i class="nav-icon fas fa-calendar-check"></i>
              <p>Student Attendance</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  {{-- Content Wrapper --}}
  <div class="content-wrapper p-3">
    @yield('content')
  </div>

  {{-- Footer --}}
  <footer class="main-footer text-center">
    <strong>&copy; {{ date('Y') }} School Management.</strong> All rights reserved.
  </footer>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@stack('scripts')
 
</body>
</html>
