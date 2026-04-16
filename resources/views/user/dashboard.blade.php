@extends('user.layout')

@section('title', 'Dashboard User')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #0EA5E9;
    --primary-dark: #0284C7;
    --primary-light: #38BDF8;
    --success: #10B981;
    --warning: #F59E0B;
    --danger: #EF4444;
    --dark: #0F172A;
    --gray: #64748B;
    --light: #F1F5F9;
    --white: #FFFFFF;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif !important;
    background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 50%, #F0F9FF 100%) !important;
    min-height: 100vh;
}

.dashboard-wrapper {
    padding: 60px 0;
}

/* ========== HEADER CARD ========== */
.header-card {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    padding: 48px;
    border-radius: 32px;
    color: var(--white);
    box-shadow: 
        0 20px 60px rgba(14, 165, 233, 0.25),
        0 0 0 1px rgba(255, 255, 255, 0.1) inset;
    position: relative;
    overflow: hidden;
    margin-bottom: 48px;
}

.header-card::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
    top: -150px;
    right: -150px;
    border-radius: 50%;
}

.header-card::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    bottom: -100px;
    left: -100px;
    border-radius: 50%;
}

.header-content {
    position: relative;
    z-index: 2;
}

.header-title {
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}

.header-subtitle {
    font-size: 1.125rem;
    opacity: 0.9;
    margin-bottom: 20px;
    font-weight: 300;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.875rem;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.status-badge .status-dot {
    width: 8px;
    height: 8px;
    background: #10B981;
    border-radius: 50%;
    animation: pulse-dot 2s ease-in-out infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.7; transform: scale(1.2); }
}

/* ========== FEATURE CARDS ========== */
.feature-card {
    background: var(--white);
    border-radius: 24px;
    padding: 40px 32px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.feature-card:hover::before {
    transform: scaleX(1);
}

.feature-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.15);
    border-color: transparent;
}

.feature-icon-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    transition: all 0.3s ease;
    position: relative;
}

.feature-card:hover .feature-icon-wrapper {
    transform: scale(1.1) rotate(-5deg);
}

.feature-icon-wrapper.icon-primary {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(56, 189, 248, 0.15) 100%);
}

.feature-icon-wrapper.icon-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(52, 211, 153, 0.15) 100%);
}

.feature-icon-wrapper.icon-warning {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(251, 191, 36, 0.15) 100%);
}

.feature-icon-wrapper i {
    font-size: 2.5rem;
}

.feature-card h5 {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 12px;
}

.feature-card p {
    color: var(--gray);
    font-size: 0.9375rem;
    line-height: 1.6;
    margin-bottom: 24px;
    font-weight: 300;
}

.btn-modern {
    padding: 14px 32px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    border: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-modern:hover {
    transform: translateY(-2px);
}

.btn-primary.btn-modern {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    box-shadow: 0 8px 24px rgba(14, 165, 233, 0.3);
}

.btn-primary.btn-modern:hover {
    box-shadow: 0 12px 32px rgba(14, 165, 233, 0.4);
}

.btn-success.btn-modern {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
}

.btn-success.btn-modern:hover {
    box-shadow: 0 12px 32px rgba(16, 185, 129, 0.4);
}

.btn-warning.btn-modern {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    box-shadow: 0 8px 24px rgba(245, 158, 11, 0.3);
}

.btn-warning.btn-modern:hover {
    box-shadow: 0 12px 32px rgba(245, 158, 11, 0.4);
}

/* ========== SECTION TITLE ========== */
.section-header {
    margin-bottom: 32px;
}

.section-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-subtitle {
    color: var(--gray);
    font-size: 1rem;
    font-weight: 300;
}

/* ========== CHART CARD ========== */
.chart-card {
    background: var(--white);
    border-radius: 28px;
    padding: 48px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    border: 1px solid #E2E8F0;
    transition: all 0.3s ease;
}

.chart-card:hover {
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.1);
}

.chart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 32px;
}

.chart-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
}

.chart-legend {
    display: flex;
    gap: 24px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
    color: var(--gray);
}

.legend-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.legend-dot.lost {
    background: #EF4444;
}

.legend-dot.found {
    background: #10B981;
}

/* ========== INFO CARDS ========== */
.info-card {
    background: var(--white);
    border-radius: 20px;
    padding: 24px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    margin-bottom: 16px;
    display: flex;
    align-items: start;
    gap: 16px;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateX(8px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}

.info-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.info-icon.icon-info {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(56, 189, 248, 0.15) 100%);
    color: var(--primary);
}

.info-icon.icon-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(52, 211, 153, 0.15) 100%);
    color: var(--success);
}

.info-content {
    flex: 1;
}

.info-content strong {
    font-weight: 600;
    color: var(--dark);
    display: block;
    margin-bottom: 4px;
}

.info-content p {
    color: var(--gray);
    font-size: 0.9375rem;
    margin: 0;
    line-height: 1.6;
}

/* ========== STATS GRID ========== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 48px;
}

.stat-card {
    background: var(--white);
    border-radius: 20px;
    padding: 28px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(14, 165, 233, 0.1);
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
}

.stat-label {
    color: var(--gray);
    font-size: 0.9375rem;
    font-weight: 500;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .dashboard-wrapper {
        padding: 40px 0;
    }
    
    .header-card {
        padding: 32px 24px;
    }
    
    .chart-card {
        padding: 24px;
    }
    
    .chart-header {
        flex-direction: column;
        align-items: start;
        gap: 16px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}

/* ========== ANIMATIONS ========== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-in {
    animation: fadeInUp 0.6s ease-out forwards;
}

</style>

<div class="container dashboard-wrapper">

    {{-- ========== HEADER CARD ========== --}}
    <div class="header-card animate-in">
        <div class="header-content">
            <h2 class="header-title">Selamat Datang Kembali 👋</h2>
            <p class="header-subtitle">Dashboard User — Sistem Lost & Found</p>
            <div class="status-badge">
                <span class="status-dot"></span>
                <span>Status User Aktif</span>
            </div>
        </div>
    </div>

    {{-- ========== FITUR CEPAT ========== --}}
    <div class="section-header">
        <h4 class="section-title">
            <i class="bi bi-lightning-charge-fill" style="color: var(--primary);"></i>
            Aksi Cepat
        </h4>
        <p class="section-subtitle">Pilih tindakan yang ingin Anda lakukan</p>
    </div>

    <div class="row g-4 mb-5">
    <div class="col-lg-4 col-md-6">
        <div class="feature-card animate-in" style="animation-delay: 0.1s;">
            <div class="feature-icon-wrapper icon-primary">
                <i class="bi bi-plus-circle-fill text-primary"></i>
                <span class="material-symbols-outlined ms-1">add_circle</span>
            </div>
            <h5>Laporkan Barang Hilang</h5>
            <p>Buat laporan barang hilangmu agar cepat ditemukan kembali oleh sistem.</p>
            <a href="{{ route('lost.create') }}" class="btn btn-primary btn-modern">
                Buat Laporan
                <i class="bi bi-arrow-right"></i>
                <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;">chevron_right</span>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="feature-card animate-in" style="animation-delay: 0.2s;">
            <div class="feature-icon-wrapper icon-success">
                <i class="bi bi-search-heart-fill text-success"></i>
                <span class="material-symbols-outlined ms-1">search</span>
            </div>
            <h5>Cari Barang Ditemukan</h5>
            <p>Telusuri barang yang ditemukan oleh pengguna lain di sistem kami.</p>
            <a href="{{ route('found.index') }}" class="btn btn-success btn-modern">
                Telusuri Sekarang
                <i class="bi bi-arrow-right"></i>
                <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;">chevron_right</span>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="feature-card animate-in" style="animation-delay: 0.3s;">
            <div class="feature-icon-wrapper icon-warning">
                <i class="bi bi-bell-fill text-warning"></i>
                <span class="material-symbols-outlined ms-1">notifications</span>
            </div>
            <h5>Notifikasi</h5>
            <p>Lihat update terbaru dan notifikasi penting dari laporan Anda.</p>
            <a href="{{ route('user.notifications') }}" class="btn btn-warning btn-modern">
                Lihat Notifikasi
                <i class="bi bi-arrow-right"></i>
                <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;">chevron_right</span>
            </a>
        </div>
    </div>
</div>

    {{-- ========== STATISTIK ========== --}}
    <div class="section-header mt-5">
        <h4 class="section-title">
            <i class="bi bi-graph-up-arrow" style="color: var(--primary);"></i>
            Statistik Laporan
        </h4>
        <p class="section-subtitle">Grafik laporan barang hilang dan ditemukan per bulan</p>
    </div>

    <div class="chart-card animate-in">
        <canvas id="reportChart" height="100"></canvas>
    </div>

    {{-- ========== TIPS & INFORMASI ========== --}}
    <div class="section-header mt-5">
    <h4 class="section-title">
        <i class="bi bi-lightbulb-fill" style="color: var(--warning);"></i>
        <span class="material-symbols-outlined" style="font-size:22px; vertical-align:middle; margin-left:4px;">
            emoji_objects
        </span>
        Tips & Informasi
    </h4>
    <p class="section-subtitle">
        <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;margin-right:4px;">
            menu_book
        </span>
        Panduan untuk memaksimalkan penggunaan sistem
    </p>
</div>

<div class="info-card animate-in">
    <div class="info-icon icon-info">
        <i class="bi bi-info-circle-fill"></i>
        <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;margin-left:3px;">
            tips_and_updates
        </span>
    </div>
    <div class="info-content">
        <strong>
            Tips Membuat Laporan
            <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;margin-left:3px;">
                edit_note
            </span>
        </strong>
        <p>Cantumkan lokasi detail, foto barang, ciri-ciri khusus, dan kontak yang aktif agar barang Anda cepat ditemukan.</p>
    </div>
</div>

<div class="info-card animate-in">
    <div class="info-icon icon-success">
        <i class="bi bi-check-circle-fill"></i>
        <span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle;margin-left:3px;">
            handshake
        </span>
    </div>
    <div class="info-content">
        <strong>
            Sudah Bertemu Pemilik?
            <span class="material-symbols-outlined" style="font-size:18px;margin-left:3px;vertical-align:middle;">
                verified
            </span>
        </strong>
        <p>Segera lakukan proses serah-terima dan validasi melalui sistem untuk menyelesaikan laporan dengan aman.</p>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Chart Configuration
const ctx = document.getElementById('reportChart').getContext('2d');

// Gradient for Lost Items
const lostGradient = ctx.createLinearGradient(0, 0, 0, 400);
lostGradient.addColorStop(0, 'rgba(239, 68, 68, 0.3)');
lostGradient.addColorStop(1, 'rgba(239, 68, 68, 0.01)');

// Gradient for Found Items
const foundGradient = ctx.createLinearGradient(0, 0, 0, 400);
foundGradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
foundGradient.addColorStop(1, 'rgba(16, 185, 129, 0.01)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($months),
        datasets: [
            {
                label: 'Barang Hilang',
                data: @json($lostData),
                borderColor: '#EF4444',
                backgroundColor: lostGradient,
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#EF4444',
                pointBorderColor: '#fff',
                pointBorderWidth: 3,
                fill: true
            },
            {
                label: 'Barang Ditemukan',
                data: @json($foundData),
                borderColor: '#10B981',
                backgroundColor: foundGradient,
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: '#10B981',
                pointBorderColor: '#fff',
                pointBorderWidth: 3,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    font: {
                        family: 'Poppins',
                        size: 13,
                        weight: '600'
                    },
                    usePointStyle: true,
                    pointStyle: 'circle'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.95)',
                titleFont: {
                    family: 'Poppins',
                    size: 14,
                    weight: '600'
                },
                bodyFont: {
                    family: 'Poppins',
                    size: 13
                },
                padding: 16,
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                cornerRadius: 12,
                displayColors: true,
                boxPadding: 8
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    font: {
                        family: 'Poppins',
                        size: 12
                    },
                    color: '#64748B',
                    padding: 12
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    font: {
                        family: 'Poppins',
                        size: 12
                    },
                    color: '#64748B',
                    padding: 12
                }
            }
        }
    }
});
</script>

@endsection