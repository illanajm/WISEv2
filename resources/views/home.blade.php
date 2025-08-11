@extends('layouts.admin')

@section('content')
<div class="">
    <div class="row">
        <!-- Line Chart (Full Width on Top) -->
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header text-black">
                    <strong>Score Trend</strong>
                </div>
                <div class="card-body">
                    <canvas id="lineChart" height="50"></canvas> <!-- Adjusted height -->
                </div>
            </div>
        </div>
    
        <!-- Bar Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header text-black">
                    <strong>Course Progress</strong>
                </div>
                <div class="card-body">
                    <canvas id="barChart" height="100"></canvas>
                </div>
            </div>
        </div>
    
        <!-- Pie Chart -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header text-black">
                    <strong>Over all student</strong>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" height="260"></canvas>
                </div>
            </div>
        </div>
    
        {{-- <!-- Doughnut Chart -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">
                    <strong>Course Categories</strong>
                </div>
                <div class="card-body">
                    <canvas id="doughnutChart" height="200"></canvas>
                </div>
            </div>
        </div> --}}
    </div>
    
</div>
@endsection

@section('scripts')
@parent
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart (Course Completion)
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
                y: { beginAtZero: true, max: 100 }
            }
        }
    });

    // Pie Chart (Exam Results)
    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Passed', 'Failed'],
            datasets: [{
                data: [80, 20],
                backgroundColor: ['black', 'blue'],
                borderWidth: 1
            }]
        },
        options: { responsive: true,
        maintainAspectRatio: false // <-- Add this


        }
    });

    const lineCtx = document.getElementById('lineChart').getContext('2d');

// Plugin to draw light gray background
const lightGrayBg = {
    id: 'customCanvasBackgroundColor',
    beforeDraw: (chart) => {
        const ctx = chart.canvas.getContext('2d');
        ctx.save();
        ctx.globalCompositeOperation = 'destination-over';
        ctx.fillStyle = '#f8f9fa'; // Light gray (Bootstrap's bg-light)
        ctx.fillRect(0, 0, chart.width, chart.height);
        ctx.restore();
    }
};

new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [
            {
                label: 'Score A',
                data: [5, 20, 35, 40, 37, 56, 80],
                fill: false,
                borderColor: 'rgba(0, 123, 255, 0.9)',
                tension: 0.3
            },
            {
                label: 'Score B',
                data: [0, 15, 25, 35, 32, 35, 75],
                fill: false,
                borderColor: 'black',
                tension: 0.3
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, max: 100 }
        }
    },
    plugins: [lightGrayBg] // Use the background plugin here
});


    // Doughnut Chart (Course Categories)
    const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
    new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Science', 'Arts', 'Technology', 'Business'],
            datasets: [{
                data: [25, 20, 35, 20],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(255, 87, 34, 0.8)',
                    'rgba(76, 175, 80, 0.8)',
                    'rgba(33, 150, 243, 0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: { responsive: true }
    });
</script>
@endsection
