@extends('layout.main')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

  .dash-wrapper {
    padding: 28px 32px;
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: #f0f5ff;
  }
  .dash-header { margin-bottom: 28px; }
  .dash-header h1 { font-size: 1.75rem; font-weight: 800; color: #1e293b; margin: 0; }
  .dash-header p { color: #94a3b8; font-weight: 500; font-size: 0.9rem; margin: 4px 0 0; }

  .stat-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 28px; }
  .stat-card { background: #fff; border-radius: 16px; padding: 24px; display: flex; align-items: center; gap: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s; border: 1px solid rgba(0,0,0,0.04); }
  .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
  .stat-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
  .stat-icon.students { background: linear-gradient(135deg, #6366f1, #818cf8); color: #fff; }
  .stat-icon.schools { background: linear-gradient(135deg, #f43f5e, #fb7185); color: #fff; }
  .stat-icon.sectors { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: #fff; }
  .stat-icon.recent { background: linear-gradient(135deg, #10b981, #34d399); color: #fff; }
  .stat-info h3 { font-size: 1.7rem; font-weight: 800; color: #1e293b; margin: 0; line-height: 1; }
  .stat-info span { font-size: 0.82rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }

  .charts-row { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px; }
  @media (max-width: 992px) { .charts-row { grid-template-columns: 1fr; } }
  .chart-card { background: #fff; border-radius: 16px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 16px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.04); }
  .chart-card h4 { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0 0 6px; }
  .chart-card .chart-subtitle { font-size: 0.82rem; color: #94a3b8; font-weight: 500; margin-bottom: 20px; }
  .chart-container { position: relative; height: 320px; }

  .donut-wrapper { position: relative; }
  .donut-center { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none; }
  .donut-center h2 { font-size: 2rem; font-weight: 800; color: #1e293b; margin: 0; line-height: 1; }
  .donut-center span { font-size: 0.78rem; color: #94a3b8; font-weight: 600; }

  .sector-legend { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 18px; padding-top: 16px; border-top: 1px solid #f1f5f9; }
  .legend-item { display: flex; align-items: center; gap: 8px; font-size: 0.82rem; font-weight: 600; color: #475569; }
  .legend-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

  .quick-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
  .quick-action-card { background: #fff; border-radius: 14px; padding: 20px 24px; display: flex; align-items: center; gap: 14px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.04); text-decoration: none; color: #1e293b; font-weight: 700; font-size: 0.92rem; transition: all 0.2s; }
  .quick-action-card:hover { background: #6366f1; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,0.25); }
  .quick-action-card i { font-size: 1.2rem; opacity: 0.7; }
  .quick-action-card:hover i { opacity: 1; }
</style>

<div class="dash-wrapper">
  <div class="dash-header">
    <h1>Dashboard</h1>
    <p>Welcome back! Here is an overview of your school management system.</p>
  </div>

  <div class="stat-cards">
    <div class="stat-card">
      <div class="stat-icon students"><i class="icon-people"></i></div>
      <div class="stat-info">
        <h3>{{ $numberOfStudents }}</h3>
        <span>Total Students</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon schools"><i class="icon-home"></i></div>
      <div class="stat-info">
        <h3>{{ $numberOfSchools }}</h3>
        <span>Schools</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon sectors"><i class="icon-book-open"></i></div>
      <div class="stat-info">
        <h3>{{ $numberOfSectors }}</h3>
        <span>Sectors</span>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon recent"><i class="icon-arrow-up"></i></div>
      <div class="stat-info">
        <h3>{{ $recentStudents }}</h3>
        <span>New (last 7 days)</span>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-8 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Student Registrations</h4>
          <p class="chart-subtitle" style="font-size:0.82rem;color:#94a3b8;font-weight:500;margin-bottom:20px;">Number of students registered per day (last 16 days)</p>
          <div class="chart-container" style="position:relative;height:320px;">
            <canvas id="students-bar-chart"></canvas>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Students per Sector</h4>
          <div class="aligner-wrapper py-3">
            <div class="doughnut-chart-height">
              <canvas id="sectors-donut-chart" height="210"></canvas>
            </div>
            <div class="wrapper d-flex flex-column justify-content-center absolute absolute-center">
              <h2 class="text-center mb-0 font-weight-bold">{{ $numberOfStudents }}</h2>
              <small class="d-block text-center text-muted font-weight-semibold mb-0">Total Students</small>
            </div>
          </div>
          <div class="wrapper mt-4 d-flex flex-wrap align-items-center" id="sector-legend"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="quick-actions">
    <a href="{{ route('students.create') }}" class="quick-action-card">
      <i class="icon-user-follow"></i> Add Student
    </a>
    <a href="{{ route('schools.create') }}" class="quick-action-card">
      <i class="icon-home"></i> Add School
    </a>
    <a href="{{ route('sectors.create') }}" class="quick-action-card">
      <i class="icon-book-open"></i> Add Sector
    </a>
    <a href="{{ route('students.stats') }}" class="quick-action-card">
      <i class="icon-chart"></i> View Statistics
    </a>
  </div>
</div>

@endsection

@section('scripts')
<script>
  var barCtx = document.getElementById('students-bar-chart');
  if (barCtx) {
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: [{!! implode(",", $labels) !!}],
        datasets: [{
          label: 'Students Registered',
          data: [{!! implode(",", $numberOfStudentsAsArray) !!}],
          backgroundColor: 'rgba(99, 102, 241, 0.85)',
          hoverBackgroundColor: 'rgba(99, 102, 241, 1)',
          borderRadius: 8,
          barPercentage: 0.5,
          categoryPercentage: 0.7,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: {
            border: { display: false },
            grid: { display: false },
            ticks: { color: "#94a3b8", font: { weight: 500 } },
          },
          y: {
            border: { display: false },
            grid: { color: "#f1f5f9" },
            ticks: {
              color: "#94a3b8",
              font: { weight: 500 },
              stepSize: 1,
              beginAtZero: true,
            },
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1e293b',
            titleFont: { weight: 700 },
            bodyFont: { weight: 500 },
            padding: 12,
            cornerRadius: 8,
            displayColors: false,
            callbacks: {
              label: function(ctx) {
                return ctx.parsed.y + ' student(s)';
              }
            }
          }
        }
      },
    });
  }

  var donutCtx = document.getElementById('sectors-donut-chart');
  if (donutCtx) {
    var sectorLabels = [{!! implode(",", $sectorLabels) !!}];
    var sectorCounts = [{!! implode(",", $sectorCounts) !!}];

    var donutColors = [
      '#ffca00', '#38ce3c', '#ff4d6b', '#4d83ff', '#a855f7',
      '#14b8a6', '#f97316', '#ec4899', '#06b6d4', '#eab308',
      '#8b5cf6', '#ef4444', '#22c55e', '#3b82f6', '#f43f5e'
    ];

    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: sectorLabels,
        datasets: [{
          data: sectorCounts,
          backgroundColor: donutColors.slice(0, sectorLabels.length),
          borderColor: donutColors.slice(0, sectorLabels.length)
        }]
      },
      options: {
        cutout: 75,
        animationEasing: "easeOutBounce",
        animateRotate: true,
        animateScale: false,
        responsive: true,
        maintainAspectRatio: true,
        showScale: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(ctx) {
                var total = ctx.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                var pct = total > 0 ? Math.round(ctx.parsed * 100 / total) : 0;
                return ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
              }
            }
          }
        }
      },
    });

    var legendEl = document.getElementById('sector-legend');
    for (var i = 0; i < sectorLabels.length; i++) {
      var item = document.createElement('div');
      item.className = 'd-flex';
      item.innerHTML = '<span class="square-indicator ms-2" style="background:' + donutColors[i % donutColors.length] + '"></span><p class="mb-0 ms-2">' + sectorLabels[i] + ' (' + sectorCounts[i] + ')</p>';
      legendEl.appendChild(item);
    }
  }
</script>
@endsection
