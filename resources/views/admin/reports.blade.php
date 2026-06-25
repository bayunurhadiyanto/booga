@extends('layouts.admin')

@section('title', 'BOOGA - Reports')
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
@section('page-title', 'Revenue Reports')

@section('content')
    <div class="row g-4 mb-6">
        <div class="col-md-4">
            <div class="card border-minimal p-4">
                <h6 class="text-muted mb-2">Revenue Today</h6>
                <div class="fs-4 fw-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-minimal p-4">
                <h6 class="text-muted mb-2">Revenue This Week</h6>
                <div class="fs-4 fw-bold">Rp {{ number_format($weekRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-minimal p-4">
                <h6 class="text-muted mb-2">Revenue This Month</h6>
                <div class="fs-4 fw-bold">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="card border-minimal p-4 mt-4 mb-4">
        <h5 class="mb-4">Revenue in the last 12 months</h5>
        <div class="chart-container" style="height: 400px; padding: 20px 0;">
            <canvas id="monthlyRevenueChart"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('monthlyRevenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: {!! json_encode(array_values($monthlyRevenue)) !!},
                    backgroundColor: '#3b82f6', // blue
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        },
                        grid: {
                            color: '#f3f4f6'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
