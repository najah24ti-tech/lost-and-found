@extends('user.layout')

@section('title', 'Notifikasi')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

<style>
:root {
    --primary: #6366F1;
    --primary-dark: #4F46E5;
    --primary-light: #818CF8;
    --bg-main: #F8FAFC;
    --card-bg: #FFFFFF;
    --text-dark: #0F172A;
    --text-muted: #64748B;
    --border: #E2E8F0;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 16px rgba(99, 102, 241, 0.08);
    --shadow-lg: 0 12px 40px rgba(99, 102, 241, 0.15);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    background: var(--bg-main) !important;
    min-height: 100vh;
}

/* ========== CONTAINER ========== */
.notif-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 20px 60px;
}

/* ========== HEADER ========== */
.notif-header-container {
    margin-bottom: 40px;
    animation: fadeInDown 0.6s ease;
}

.notif-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 8px;
}

.notif-icon-badge {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
    animation: pulse-icon 2s ease-in-out infinite;
}

@keyframes pulse-icon {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.notif-icon-badge .material-icons-round {
    font-size: 28px;
    color: white;
}

.notif-header-text h1 {
    font-size: 2rem;
    font-weight: 800;
    color: var(--text-dark);
    margin: 0;
    letter-spacing: -0.02em;
}

.notif-subtitle {
    color: var(--text-muted);
    font-size: 0.9375rem;
    font-weight: 500;
    margin-top: 4px;
}

.notif-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: rgba(99, 102, 241, 0.1);
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 600;
    color: var(--primary);
}

/* ========== NOTIFICATION CARDS ========== */
.notif-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 24px;
    margin-bottom: 16px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.5s ease backwards;
}

.notif-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, var(--primary) 0%, var(--primary-light) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.notif-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-light);
}

.notif-card:hover::before {
    opacity: 1;
}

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

.notif-card:nth-child(1) { animation-delay: 0.05s; }
.notif-card:nth-child(2) { animation-delay: 0.1s; }
.notif-card:nth-child(3) { animation-delay: 0.15s; }
.notif-card:nth-child(4) { animation-delay: 0.2s; }
.notif-card:nth-child(5) { animation-delay: 0.25s; }

.notif-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 12px;
}

.notif-title-wrapper {
    flex: 1;
}

.notif-title {
    font-size: 1.0625rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
    line-height: 1.4;
}

.notif-dot {
    width: 8px;
    height: 8px;
    background: var(--primary);
    border-radius: 50%;
    flex-shrink: 0;
    animation: pulse-dot 2s ease-in-out infinite;
}

@keyframes pulse-dot {
    0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
    50% { opacity: 0.8; box-shadow: 0 0 0 6px rgba(99, 102, 241, 0); }
}

.notif-time {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--text-muted);
    font-size: 0.8125rem;
    font-weight: 500;
}

.notif-time .material-icons-round {
    font-size: 16px;
}

.notif-message {
    color: var(--text-dark);
    font-size: 0.9375rem;
    line-height: 1.6;
    font-weight: 400;
}

/* ========== EMPTY STATE ========== */
.notif-empty-state {
    text-align: center;
    padding: 80px 40px;
    background: var(--card-bg);
    border-radius: 24px;
    border: 2px dashed var(--border);
    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.empty-icon-wrapper {
    width: 120px;
    height: 120px;
    margin: 0 auto 24px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(129, 140, 248, 0.05) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.empty-icon-wrapper::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 2px dashed var(--primary-light);
    opacity: 0.3;
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.empty-icon-wrapper .material-icons-round {
    font-size: 64px;
    color: var(--primary);
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.empty-description {
    color: var(--text-muted);
    font-size: 1rem;
    margin-bottom: 24px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.btn-explore {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
}

.btn-explore:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    color: white;
}

.btn-explore .material-icons-round {
    font-size: 20px;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .notif-wrapper {
        padding: 24px 16px 40px;
    }

    .notif-header-text h1 {
        font-size: 1.5rem;
    }

    .notif-icon-badge {
        width: 48px;
        height: 48px;
    }

    .notif-icon-badge .material-icons-round {
        font-size: 24px;
    }

    .notif-card {
        padding: 20px;
    }

    .empty-icon-wrapper {
        width: 100px;
        height: 100px;
    }

    .empty-icon-wrapper .material-icons-round {
        font-size: 48px;
    }

    .notif-empty-state {
        padding: 60px 24px;
    }
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<div class="notif-wrapper">

    {{-- ========== HEADER ========== --}}
    <div class="notif-header-container">
        <div class="notif-header">
            <div class="notif-icon-badge">
                <span class="material-icons-round">notifications_active</span>
            </div>
            <div class="notif-header-text">
                <h1>Notifikasi</h1>
                @if($notifications->count() > 0)
                    <span class="notif-count-badge">
                        <span class="material-icons-round" style="font-size: 16px;">circle_notifications</span>
                        {{ $notifications->count() }} Notifikasi baru
                    </span>
                @endif
            </div>
        </div>
        <p class="notif-subtitle">Pantau semua update dan perubahan status laporan Anda</p>
    </div>

    {{-- ========== EMPTY STATE ========== --}}
    @if($notifications->count() == 0)

        <div class="notif-empty-state">
            <div class="empty-icon-wrapper">
                <span class="material-icons-round">notifications_off</span>
            </div>
            <h3 class="empty-title">Belum Ada Notifikasi</h3>
            <p class="empty-description">
                Notifikasi akan muncul di sini ketika ada update atau perubahan status pada laporan Anda
            </p>
            <a href="{{ route('user.dashboard') }}" class="btn-explore">
                <span class="material-icons-round">explore</span>
                Kembali ke Dashboard
            </a>
        </div>

    @else

        {{-- ========== NOTIFICATION LIST ========== --}}
        @foreach($notifications as $notif)
        <div class="notif-card">
            <div class="notif-card-header">
                <div class="notif-title-wrapper">
                    <div class="notif-title">
                        <span class="notif-dot"></span>
                        {{ $notif->title }}
                    </div>
                    <div class="notif-time">
                        <span class="material-icons-round">schedule</span>
                        {{ $notif->created_at->format('d M Y • H:i') }}
                    </div>
                </div>
            </div>
            <div class="notif-message">
                {{ $notif->message }}
            </div>
        </div>
        @endforeach

    @endif

</div>

@endsection