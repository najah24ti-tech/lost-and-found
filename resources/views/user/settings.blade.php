@extends('user.layout')
@section('title','User Settings')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">

<style>
:root {
    --primary: #6366F1;
    --primary-dark: #4F46E5;
    --primary-light: #818CF8;
    --secondary: #0F172A;
    --success: #10B981;
    --bg-main: #F8FAFC;
    --card-bg: #FFFFFF;
    --text-dark: #0F172A;
    --text-muted: #64748B;
    --border: #E2E8F0;
    --input-bg: #F8FAFC;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 16px rgba(99, 102, 241, 0.08);
    --shadow-lg: 0 20px 60px rgba(99, 102, 241, 0.12);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif !important;
    background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 50%, #F0F9FF 100%) !important;
    min-height: 100vh;
}

/* ========== WRAPPER ========== */
.settings-wrapper {
    padding: 60px 0;
    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* ========== PAGE HEADER ========== */
.page-header {
    margin-bottom: 40px;
    animation: fadeInDown 0.6s ease;
}

.page-title {
    font-size: 2.25rem;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 8px;
    letter-spacing: -0.02em;
    display: flex;
    align-items: center;
    gap: 16px;
}

.title-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
}

.title-icon .material-icons-round {
    font-size: 28px;
    color: white;
}

.page-subtitle {
    color: var(--text-muted);
    font-size: 1rem;
    font-weight: 500;
    margin-left: 72px;
}

/* ========== ALERTS ========== */
.alert {
    border-radius: 16px;
    padding: 16px 20px;
    border: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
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

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    color: #059669;
    border-left: 4px solid #10B981;
}

.alert-danger {
    background: rgba(239, 68, 68, 0.1);
    color: #DC2626;
    border-left: 4px solid #EF4444;
}

.alert::before {
    content: '✓';
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: currentColor;
    color: white;
    font-weight: 700;
    font-size: 14px;
}

.alert-danger::before {
    content: '!';
}

/* ========== CARDS GRID ========== */
.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
    gap: 32px;
}

/* ========== SETTING CARD ========== */
.setting-card {
    background: var(--card-bg);
    border-radius: 24px;
    padding: 40px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow-md);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease backwards;
}

.setting-card:nth-child(1) { animation-delay: 0.1s; }
.setting-card:nth-child(2) { animation-delay: 0.2s; }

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

.setting-card::before {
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

.setting-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-light);
}

.setting-card:hover::before {
    transform: scaleX(1);
}

/* ========== CARD HEADER ========== */
.card-header-custom {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--border);
}

.card-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(129, 140, 248, 0.15) 100%);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.setting-card:hover .card-icon {
    transform: rotate(-5deg) scale(1.1);
}

.card-icon .material-icons-round {
    font-size: 28px;
    color: var(--primary);
}

.card-icon.icon-lock {
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.1) 0%, rgba(51, 65, 85, 0.15) 100%);
}

.card-icon.icon-lock .material-icons-round {
    color: var(--secondary);
}

.card-title-wrapper h3 {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.card-subtitle {
    color: var(--text-muted);
    font-size: 0.875rem;
    font-weight: 500;
}

/* ========== AVATAR SECTION ========== */
.avatar-section {
    text-align: center;
    margin-bottom: 36px;
    position: relative;
}

.avatar-wrapper {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.avatar-image {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 50%;
    border: 4px solid var(--card-bg);
    box-shadow: 0 12px 40px rgba(99, 102, 241, 0.25);
    transition: all 0.3s ease;
}

.avatar-image:hover {
    transform: scale(1.08);
    box-shadow: 0 16px 50px rgba(99, 102, 241, 0.35);
}

.avatar-badge {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid var(--card-bg);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.avatar-badge .material-icons-round {
    font-size: 18px;
    color: white;
}

.upload-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 28px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9375rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
    border: none;
}

.upload-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(99, 102, 241, 0.4);
}

.upload-button .material-icons-round {
    font-size: 20px;
}

/* ========== FORM ELEMENTS ========== */
.form-group {
    margin-bottom: 24px;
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
    background: var(--input-bg);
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

.form-control:read-only {
    background: #F1F5F9;
    cursor: not-allowed;
    color: var(--text-muted);
}

.form-control::placeholder {
    color: #94A3B8;
    font-weight: 400;
}

/* ========== LOCK BADGE ========== */
.lock-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: rgba(15, 23, 42, 0.08);
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-muted);
    margin-left: 8px;
}

.lock-badge .material-icons-round {
    font-size: 14px;
}

/* ========== BUTTONS ========== */
.btn-action {
    width: 100%;
    padding: 16px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 8px;
    cursor: pointer;
}

.btn-action .material-icons-round {
    font-size: 22px;
}

.btn-primary-custom {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.3);
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(99, 102, 241, 0.4);
}

.btn-secondary-custom {
    background: linear-gradient(135deg, var(--secondary) 0%, #1E293B 100%);
    color: white;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.3);
}

.btn-secondary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.4);
}

/* ========== DIVIDER ========== */
.form-divider {
    height: 1px;
    background: linear-gradient(90deg, transparent 0%, var(--border) 50%, transparent 100%);
    margin: 32px 0;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
    
    .page-title {
        font-size: 1.75rem;
    }
    
    .page-subtitle {
        margin-left: 0;
        margin-top: 8px;
    }
    
    .setting-card {
        padding: 32px 24px;
    }
}

@media (max-width: 576px) {
    .settings-wrapper {
        padding: 40px 0;
    }
    
    .page-title {
        font-size: 1.5rem;
        flex-direction: column;
        align-items: start;
    }
    
    .title-icon {
        width: 48px;
        height: 48px;
    }
    
    .title-icon .material-icons-round {
        font-size: 24px;
    }
    
    .avatar-image {
        width: 120px;
        height: 120px;
    }
}

/* ========== ANIMATIONS ========== */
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

<div class="settings-wrapper">
    <div class="container" style="max-width: 1200px;">

        {{-- ========== PAGE HEADER ========== --}}
        <div class="page-header">
            <h1 class="page-title">
                <div class="title-icon">
                    <span class="material-icons-round">settings</span>
                </div>
                <span>Pengaturan Akun</span>
            </h1>
            <p class="page-subtitle">Kelola informasi profil dan keamanan akun Anda</p>
        </div>

        {{-- ========== ALERTS ========== --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- ========== SETTINGS GRID ========== --}}
        <div class="settings-grid">

            {{-- ========== PROFILE CARD ========== --}}
            <div class="setting-card">
                <div class="card-header-custom">
                    <div class="card-icon">
                        <span class="material-icons-round">account_circle</span>
                    </div>
                    <div class="card-title-wrapper">
                        <h3>Profil Pengguna</h3>
                        <p class="card-subtitle">Perbarui informasi personal Anda</p>
                    </div>
                </div>

                <form action="{{ route('user.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Avatar Section --}}
                    <div class="avatar-section">
                        <div class="avatar-wrapper">
                            <img id="previewImage" class="avatar-image"
                                 src="{{ Auth::user()->avatar 
                                    ? asset('storage/avatar/' . Auth::user()->avatar) 
                                    : asset('assets/images/avatar-placeholder.png') }}"
                                 alt="Profile Avatar">
                            <div class="avatar-badge">
                                <span class="material-icons-round">verified_user</span>
                            </div>
                        </div>
                        <br>
                        <label for="avatar" class="upload-button">
                            <span class="material-icons-round">photo_camera</span>
                            Ganti Foto Profil
                        </label>
                        <input type="file" id="avatar" name="avatar" hidden onchange="loadFile(event)" accept="image/*">
                    </div>

                    <div class="form-divider"></div>

                    {{-- Full Name --}}
                    <div class="form-group">
                        <label class="form-label">
                            <span class="material-icons-round">badge</span>
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" class="form-control"
                               value="{{ Auth::user()->name }}" 
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    {{-- Email (Read Only) --}}
                    <div class="form-group">
                        <label class="form-label">
                            <span class="material-icons-round">email</span>
                            Email
                            <span class="lock-badge">
                                <span class="material-icons-round">lock</span>
                                Terkunci
                            </span>
                        </label>
                        <input type="email" class="form-control" 
                               value="{{ Auth::user()->email }}" 
                               readonly>
                    </div>

                    <button type="submit" class="btn-action btn-primary-custom">
                        <span class="material-icons-round">save</span>
                        Simpan Perubahan
                    </button>
                </form>
            </div>

            {{-- ========== PASSWORD CARD ========== --}}
            <div class="setting-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-lock">
                        <span class="material-icons-round">lock_reset</span>
                    </div>
                    <div class="card-title-wrapper">
                        <h3>Ubah Password</h3>
                        <p class="card-subtitle">Tingkatkan keamanan akun Anda</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.settings.password') }}">
                    @csrf

                    {{-- Current Password --}}
                    <div class="form-group">
                        <label class="form-label">
                            <span class="material-icons-round">password</span>
                            Password Saat Ini
                        </label>
                        <input type="password" name="current_password"
                               class="form-control"
                               placeholder="Masukkan password lama"
                               required>
                    </div>

                    {{-- New Password --}}
                    <div class="form-group">
                        <label class="form-label">
                            <span class="material-icons-round">vpn_key</span>
                            Password Baru
                        </label>
                        <input type="password" name="new_password"
                               class="form-control"
                               placeholder="Masukkan password baru"
                               required>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="form-group">
                        <label class="form-label">
                            <span class="material-icons-round">verified</span>
                            Konfirmasi Password Baru
                        </label>
                        <input type="password" name="new_password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password baru"
                               required>
                    </div>

                    <button type="submit" class="btn-action btn-secondary-custom">
                        <span class="material-icons-round">update</span>
                        Perbarui Password
                    </button>
                </form>
            </div>

        </div>

    </div>
</div>

<script>
function loadFile(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('previewImage').src = event.target.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection