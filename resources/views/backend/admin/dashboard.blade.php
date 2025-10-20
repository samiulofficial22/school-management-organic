@extends('layouts.admin')

@section('content')
<div class="content-header">
  <div class="container-fluid">
    <h1 class="m-0">📊 Dashboard</h1>
  </div>
</div>

<section class="content">
  <div class="container-fluid">

    {{-- Small Boxes --}}
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $students }}</h3>
            <p>Students</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-graduate"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $teachers }}</h3>
            <p>Teachers</p>
          </div>
          <div class="icon">
            <i class="fas fa-chalkboard-teacher"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3>{{ $classes }}</h3>
            <p>Classes</p>
          </div>
          <div class="icon">
            <i class="fas fa-school"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
          <div class="inner">
            <h3>{{ $parents }}</h3>
            <p>Parents</p>
          </div>
          <div class="icon">
            <i class="fas fa-user-friends"></i>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3>{{ $notices }}</h3>
            <p>Notices</p>
          </div>
          <div class="icon">
            <i class="fas fa-bullhorn"></i>
          </div>
        </div>
      </div>
    </div>

    {{-- Chart --}}
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Student Growth</h3>
      </div>
      <div class="card-body">
        <canvas id="studentsChart" height="100"></canvas>
      </div>
    </div>

  </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('studentsChart');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets: [{
      label: 'Students',
      data: [5, 12, 25, 40, 60, 85, 100, 120, 140, 160, 180, 200],
      borderColor: '#007bff',
      backgroundColor: 'rgba(0,123,255,0.3)',
      fill: true,
      tension: 0.4
    }]
  }
});
</script>
@endpush
