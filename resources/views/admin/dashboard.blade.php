@extends('layouts.app')

@section('content')

<style>
    .admin-page {
        background: #faf6f3;
        min-height: 100vh;
        padding: 45px 0 70px;
    }

    .admin-page .container {
        max-width: 1250px;
    }

    .welcome-panel {
        background: linear-gradient(120deg, #ead1d5, #f4e7df 60%, #e8d9d0);
        border-radius: 28px;
        padding: 38px;
        min-height: 220px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        position: relative;
        box-shadow: 0 12px 35px rgba(115, 75, 75, .09);
        animation: fadeUp .7s ease both;
    }

    .welcome-panel h1 {
        font-family: Georgia, serif;
        color: #674d4e;
        font-size: clamp(30px, 4vw, 43px);
    }

    .welcome-panel p {
        color: #80696a;
    }

    .welcome-image {
        width: 230px;
        height: 170px;
        object-fit: cover;
        border-radius: 22px;
        box-shadow: 0 12px 30px rgba(70, 40, 40, .15);
        transform: rotate(3deg);
    }

    .section-title {
        font-family: Georgia, serif;
        color: #634b4b;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #f0e8e4;
        border-radius: 23px;
        padding: 24px;
        height: 100%;
        box-shadow: 0 8px 25px rgba(90, 65, 55, .055);
        transition: .3s ease;
        animation: fadeUp .7s ease both;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 32px rgba(90, 65, 55, .12);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 22px;
        background: #f8e9eb;
        margin-bottom: 18px;
    }

    .stat-number {
        color: #634b4b;
        font-size: 30px;
        font-weight: 700;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #f0e8e4;
        border-radius: 25px;
        padding: 26px;
        box-shadow: 0 8px 25px rgba(90, 65, 55, .055);
        height: 100%;
        animation: fadeUp .8s ease both;
    }

    .table > :not(caption) > * > * {
        padding: 15px 12px;
        vertical-align: middle;
    }

    .table thead th {
        color: #987d7d;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom-color: #f0e8e4;
    }

    .table tbody td {
        color: #655858;
        border-bottom-color: #f5efec;
    }

    .soft-button {
        background: #bd8297;
        color: white;
        border-radius: 14px;
        padding: 10px 19px;
        text-decoration: none;
        transition: .25s;
    }

    .soft-button:hover {
        background: #a96c83;
        color: white;
        transform: translateY(-2px);
    }

    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media(max-width: 767px) {
        .welcome-panel {
            padding: 25px;
        }

        .welcome-image {
            display: none;
        }
    }
</style>

<div class="admin-page">
<div class="container">

    <div class="welcome-panel mb-5">
        <div>
            <p class="text-uppercase mb-2" style="letter-spacing: 3px;">
                VADIVA STUDIO MANAGEMENT
            </p>

            <h1>Welcome Back, Admin.</h1>

            <p class="mb-4">
                Manage your studio, bookings, and customer experiences.
            </p>

            <a href="{{ route('admin.bookings') }}" class="soft-button">
                Manage Bookings →
            </a>
        </div>

        <img
            src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=600"
            class="welcome-image"
            alt="Elegant studio interior"
        >
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <h3 class="section-title">Dashboard Overview</h3>
        <p class="text-muted">A quick look at your studio performance.</p>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">📸</div>
                <p class="text-muted mb-1">Total Bookings</p>
                <div class="stat-number">{{ $totalBookings }}</div>
                <small class="text-muted">All reservations</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">💳</div>
                <p class="text-muted mb-1">Waiting Payments</p>
                <div class="stat-number">{{ $waitingPayments }}</div>
                <small class="text-muted">Need verification</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">✨</div>
                <p class="text-muted mb-1">Confirmed</p>
                <div class="stat-number">{{ $confirmedBookings }}</div>
                <small class="text-muted">Confirmed sessions</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <p class="text-muted mb-1">Customers</p>
                <div class="stat-number">{{ $totalCustomers }}</div>
                <small class="text-muted">Unique customers</small>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-5">

        <div class="col-lg-8">
            <div class="dashboard-card">
                <h5 class="section-title mb-1">Booking Analytics</h5>
                <p class="text-muted small mb-4">
                    Booking activity over the last six months.
                </p>

                <canvas id="bookingChart" height="115"></canvas>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dashboard-card">
                <h5 class="section-title mb-1">Booking Status</h5>
                <p class="text-muted small mb-4">
                    Current booking overview.
                </p>

                <canvas id="statusChart" height="190"></canvas>

                <div class="mt-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Pending</span>
                        <strong>{{ $pendingBookings }}</strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Confirmed</span>
                        <strong>{{ $confirmedCount }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="dashboard-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="section-title mb-1">Recent Bookings</h5>
                <p class="text-muted small mb-0">Latest customer reservations.</p>
            </div>

            <a href="{{ route('admin.bookings') }}" class="soft-button">
                View All
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Booking Code</th>
                        <th>Customer</th>
                        <th>Package</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td><strong>{{ $booking->booking_code }}</strong></td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->package->name }}</td>
                            <td>
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($booking->status === 'confirmed')
                                    <span class="badge bg-success rounded-pill">Confirmed</span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No bookings yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const chartFont = {
        family: 'DM Sans, sans-serif'
    };

    new Chart(document.getElementById('bookingChart'), {
        type: 'line',
        data: {
            labels: @json($monthlyLabels),
            datasets: [{
                label: 'Bookings',
                data: @json($monthlyBookings),
                borderColor: '#bd8297',
                backgroundColor: 'rgba(189, 130, 151, 0.15)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 1200
            },
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#f4eeeb' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: ['Pending', 'Confirmed'],
            datasets: [{
                label: 'Bookings',
                data: [
                    {{ $pendingBookings }},
                    {{ $confirmedCount }}
                ],
                backgroundColor: ['#e9c5a9', '#bd8297'],
                borderRadius: 10,
                maxBarThickness: 55
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            animation: {
                duration: 1200
            },
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#f4eeeb' }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });

});
</script>
@endpush
