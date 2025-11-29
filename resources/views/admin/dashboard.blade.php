@extends('layouts.app')

@section('content')

<h3 class="mb-4">Admin Dashboard</h3>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5>Total Users</h5>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5>Total Scholarships</h5>
            <h2>{{ $totalScholarships }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5>Total Applications</h5>
            <h2>{{ $totalApplicants }}</h2>
        </div>
    </div>
</div>

<div class="card p-4 mt-4 shadow-sm">
    <canvas id="adminChart" height="140"></canvas>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('adminChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Users', 'Scholarships', 'Applications'],
        datasets: [{
            label: 'System Overview',
            data: [{{ $totalUsers }}, {{ $totalScholarships }}, {{ $totalApplicants }}],
            borderWidth: 1
        }]
    }
});
</script>
@endsection
