@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Welcome, {{ auth()->user()->name }}!</h2>
    <p>You are logged in as a <strong>{{ ucfirst(auth()->user()->role) }}</strong>.</p>

    <div class="row mt-5">
        <!-- Bar Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <strong>Course Progress (Static)</strong>
                </div>
                <div class="card-body">
                    <canvas id="barChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <strong>Exam Results (Static)</strong>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    // Bar Chart Example (Course Completion %)
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: ['Math', 'Science', 'History', 'English', 'Art'],
            datasets: [{
                label: 'Completion (%)',
                data: [85, 70, 60, 90, 75],
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Pie Chart Example (Exam Results)
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Passed', 'Failed'],
            datasets: [{
                data: [80, 20],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',  // green
                    'rgba(220, 53, 69, 0.8)'   // red
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
@endsection
