@extends('layouts.app')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

<style>
/* ========== VARIABLES ========== */
:root {
    --primary: #6366F1;
    --primary-dark: #4F46E5;
    --primary-light: #818CF8;
    --text-dark: #0F172A;
    --text-muted: #64748B;
    --bg-main: #F8FAFC;
    --card-bg: #FFFFFF;
    --border: #E2E8F0;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 20px 60px rgba(99, 102, 241, 0.15);
}

/* ========== BASE ========== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* ========== LOGIN PAGE ========== */
.login-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 50%, #F0F9FF 100%);
    position: relative;
    overflow: hidden;
}

/* Background Pattern */
.login-page::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(129, 140, 248, 0.08) 0%, transparent 50%);
    animation: rotate 60s linear infinite;
    pointer-events: none;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ========== AUTH BOX ========== */
.auth-box {
    width: 100%;
    max-width: 1100px;
    display: flex;
    background: var(--card-bg);
    border-radius: 32px;
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    position: relative;
    z-index: 1;
    animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ========== FORM SECTION ========== */
.auth-form {
    width: 50%;
    padding: 60px;
    background: var(--card-bg);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Form Header */
.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.logo-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
    position: relative;
    overflow: hidden;
}

.logo-wrapper::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transform: rotate(45deg);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.logo-wrapper img {
    width: 120px;
    height: 120px;
    object-fit: contain;
    position: relative;
    z-index: 1;
}

.form-header h3 {
    font-size: 1.875rem;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 8px;
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.form-header p {
    color: var(--text-muted);
    font-size: 0.9375rem;
    font-weight: 500;
}

/* ========== ALERTS ========== */
.alert {
    border-radius: 14px;
    padding: 14px 18px;
    border: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
    animation: slideInDown 0.4s ease;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-danger {
    background: rgba(239, 68, 68, 0.1);
    color: #DC2626;
    border-left: 4px solid #EF4444;
}

.alert-danger::before {
    content: '!';
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #EF4444;
    color: white;
    font-weight: 700;
    font-size: 14px;
}

/* ========== FORM ELEMENTS ========== */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 10px;
    font-size: 0.9375rem;
}

.form-label .material-icons-round {
    font-size: 18px;
    color: var(--primary);
}

.form-control {
    height: 52px;
    border-radius: 12px;
    border: 2px solid var(--border);
    background: #F8FAFC;
    padding: 0 18px;
    font-size: 0.9375rem;
    transition: all 0.3s ease;
    font-weight: 500;
}

.form-control:focus {
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    outline: none;
}

.form-control::placeholder {
    color: #94A3B8;
    font-weight: 400;
}

/* ========== BUTTONS ========== */
.btn-login {
    width: 100%;
    height: 52px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 700;
    border: none;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
    cursor: pointer;
    margin-top: 8px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(99, 102, 241, 0.4);
}

.btn-login .material-icons-round {
    font-size: 22px;
}

/* ========== DIVIDER ========== */
.divider {
    display: flex;
    align-items: center;
    gap: 16px;
    margin: 28px 0;
    color: var(--text-muted);
    font-size: 0.875rem;
    font-weight: 500;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
}

/* ========== GOOGLE BUTTON ========== */
.google-btn {
    width: 100%;
    height: 52px;
    border-radius: 12px;
    background: white;
    border: 2px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    color: var(--text-dark);
    text-decoration: none;
    transition: all 0.3s ease;
}

.google-btn:hover {
    background: #F8FAFC;
    border-color: var(--primary-light);
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    color: var(--text-dark);
}

.google-btn img {
    width: 24px;
    height: 24px;
}

/* ========== INFO SECTION ========== */
.auth-info {
    width: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    padding: 60px 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

/* Decorative Elements */
.auth-info::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
    animation: float 8s ease-in-out infinite;
}

.auth-info::after {
    content: '';
    position: absolute;
    bottom: -50%;
    left: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: float 10s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(30px, -30px); }
}

.auth-info-content {
    position: relative;
    z-index: 1;
}

.auth-info h1 {
    font-size: 2.5rem;
    font-weight: 900;
    margin-bottom: 16px;
    letter-spacing: -0.02em;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.auth-info p {
    font-size: 1.0625rem;
    opacity: 0.95;
    margin-bottom: 40px;
    line-height: 1.7;
    font-weight: 400;
}

/* Features List */
.features-list {
    display: grid;
    gap: 16px;
    margin-bottom: 40px;
    text-align: left;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 14px 18px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.feature-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.feature-icon .material-icons-round {
    font-size: 22px;
    color: white;
}

.feature-text {
    font-size: 0.9375rem;
    font-weight: 500;
    text-align: left;
}

/* Illustration */
.img-illustration {
    width: 100%;
    max-width: 400px;
    filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.2));
    animation: floatImage 6s ease-in-out infinite;
}

@keyframes floatImage {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .auth-box {
        flex-direction: column;
        max-width: 500px;
    }

    .auth-form,
    .auth-info {
        width: 100%;
    }

    .auth-form {
        padding: 40px 32px;
    }

    .auth-info {
        padding: 50px 32px;
    }

    .auth-info h1 {
        font-size: 2rem;
    }

    .features-list {
        display: none;
    }

    .img-illustration {
        max-width: 280px;
    }
}

@media (max-width: 576px) {
    .login-page {
        padding: 20px;
    }

    .auth-form {
        padding: 32px 24px;
    }

    .logo-wrapper {
        width: 70px;
        height: 70px;
    }

    .logo-wrapper img {
        width: 40px;
        height: 40px;
    }

    .form-header h3 {
        font-size: 1.5rem;
    }

    .form-header p {
        font-size: 0.875rem;
    }

    .form-control,
    .btn-login,
    .google-btn {
        height: 48px;
    }

    .auth-info {
        padding: 40px 24px;
    }

    .auth-info h1 {
        font-size: 1.75rem;
    }

    .auth-info p {
        font-size: 0.9375rem;
    }
}

/* ========== ADDITIONAL ANIMATIONS ========== */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.05);
    }
}

.form-group {
    animation: fadeIn 0.6s ease-out backwards;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endpush

@section('content')

<div class="login-page">

    <div class="auth-box">

        {{-- ========== LEFT FORM PANEL ========== --}}
        <div class="auth-form">

            {{-- Form Header --}}
            <div class="form-header">
                <div class="logo-wrapper">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
                </div>
                <h3>
                    Welcome Back
                    <span style="font-size: 1.875rem;">👋</span>
                </h3>
                <p>Masuk untuk mengelola laporan Lost & Found</p>
            </div>

            {{-- ========== ALERTS ========== --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- ========== LOGIN FORM ========== --}}
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <span class="material-icons-round">email</span>
                        Email
                    </label>
                    <input type="email" 
                           name="email" 
                           class="form-control"
                           placeholder="nama@email.com" 
                           required 
                           autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span class="material-icons-round">lock</span>
                        Password
                    </label>
                    <input type="password" 
                           name="password" 
                           class="form-control"
                           placeholder="Masukkan password" 
                           required>
                </div>

                <button type="submit" class="btn-login">
                    <span class="material-icons-round">login</span>
                    Masuk ke Akun
                </button>
            </form>

            {{-- Divider --}}
            <div class="divider">atau lanjutkan dengan</div>

            {{-- ========== GOOGLE LOGIN ========== --}}
            <a href="{{ route('redirect.google') }}" class="google-btn">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google">
                Masuk dengan Google
            </a>

        </div>

        {{-- ========== RIGHT INFO PANEL ========== --}}
        <div class="auth-info">
            <div class="auth-info-content">
                <h1>Hello, Friend!</h1>
                <p>
                    Laporkan kehilangan, temukan barang, dan 
                    bantu pengguna lain hanya dalam satu platform.
                </p>

                {{-- Features List --}}
                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <span class="material-icons-round">edit_note</span>
                        </div>
                        <div class="feature-text">Laporkan barang hilang dengan mudah</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <span class="material-icons-round">search</span>
                        </div>
                        <div class="feature-text">Telusuri barang yang ditemukan</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <span class="material-icons-round">notifications_active</span>
                        </div>
                        <div class="feature-text">Dapatkan notifikasi real-time</div>
                    </div>
                </div>

                {{-- Illustration --}}
                <img src="{{ asset('assets/images/login-illustration.png') }}"
                     class="img-illustration"
                     alt="Illustration">
            </div>
        </div>

    </div>
</div>

@endsection