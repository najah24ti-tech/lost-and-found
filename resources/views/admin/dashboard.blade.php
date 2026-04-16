@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    /* CARD PREMIUM */
    .premium-card {
        border-radius: 20px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e8e8e8;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        transition: .3s ease;
    }
    .premium-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.12);
    }

    .stat-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(0, 123, 255, 0.1);
    }

    .stat-icon-wrapper i {
        font-size: 28px;
    }

    /* CHART CARD */
    .chart-wrapper {
        border-radius: 20px;
        padding: 28px;
        background: #ffffff;
        border: 1px solid #ececec;
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    }

    /* SECTION TITLE */
    .section-title {
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 22px;
    }

    .section-subtitle {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 25px;
    }
</style>

{{-- HEADER --}}
<div class="mb-4">
    <h2 class="fw-bold">👋 Selamat Datang, Admin!</h2>
    <p class="text-muted">Kelola sistem, pantau aktivitas, dan lihat statistik terbaru.</p>
</div>

{{-- STATISTICS SECTION --}}
<h4 class="section-title">📈 Statistik Pengguna</h4>
<p class="section-subtitle">Pantauan cepat jumlah pengguna di sistem.</p>

<div class="row g-4">

    {{-- TOTAL USERS --}}
    <div class="col-md-4">
        <div class="premium-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-1">Total Users</h6>
                <h2 class="fw-bold">{{ \App\Models\User::count() }}</h2>
            </div>
            <div class="stat-icon-wrapper bg-primary bg-opacity-10">
                <i class="bi bi-people-fill text-primary"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL ADMIN --}}
    <div class="col-md-4">
        <div class="premium-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-1">Total Admin</h6>
                <h2 class="fw-bold">{{ \App\Models\User::where('role', 'admin')->count() }}</h2>
            </div>
            <div class="stat-icon-wrapper bg-success bg-opacity-10">
                <i class="bi bi-shield-lock-fill text-success"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL USER --}}
    <div class="col-md-4">
        <div class="premium-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-muted mb-1">Total User Biasa</h6>
                <h2 class="fw-bold">{{ \App\Models\User::where('role', 'user')->count() }}</h2>
            </div>
            <div class="stat-icon-wrapper bg-warning bg-opacity-10">
                <i class="bi bi-person-badge text-warning"></i>
            </div>
        </div>
    </div>

</div>



{{-- CHART + ACTIVITY SECTION --}}
<div class="row mt-5">

    <div class="col-lg-8 mb-4">
        <h4 class="section-title">📊 Grafik Pendaftaran Pengguna</h4>
        <p class="section-subtitle">Jumlah pendaftar baru setiap bulan.</p>

        <div class="chart-wrapper">
            <canvas id="userChart" height="120"></canvas>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <h4 class="section-title">🧭 Aktivitas Terbaru</h4>
        <p class="section-subtitle">Informasi real-time sistem.</p>

        <div class="premium-card">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Login terbaru: <b>{{ now()->format('H:i') }}</b></li>
                <li class="list-group-item">Total request hari ini: <b>134</b></li>
                <li class="list-group-item">User online: <b>7</b></li>
                <li class="list-group-item">Server status: <span class="text-success fw-bold">Online</span></li>
            </ul>
        </div>
    </div>
</div>


{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('userChart').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            @foreach(range(1,12) as $month)
                "{{ DateTime::createFromFormat('!m', $month)->format('F') }}",
            @endforeach
        ],
        datasets: [{
            label: 'User Baru',
            data: [
                @foreach(range(1,12) as $month)
                    {{ \App\Models\User::whereMonth('created_at', $month)->count() }},
                @endforeach
            ],
            borderWidth: 3,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,0.18)',
            tension: 0.35,
            pointRadius: 4,
            pointBackgroundColor: '#0d6efd',
            fill: true
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

@endsection
