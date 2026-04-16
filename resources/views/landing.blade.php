@extends('layouts.app')

@section('title', 'Lost & Found – Modern Lost Item System')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />

<style>
:root {
    --primary: #0EA5E9;
    --primary-dark: #0284C7;
    --primary-light: #38BDF8;
    --secondary: #0C4A6E;
    --accent: #7DD3FC;
    --dark: #0F172A;
    --dark-light: #1E293B;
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
    font-family: 'Poppins', sans-serif;
    scroll-behavior: smooth;
    overflow-x: hidden;
    background: var(--white);
    color: var(--dark);
}

/* ========== HERO SECTION ========== */
.hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: center;
    background: linear-gradient(180deg, var(--dark) 0%, var(--dark-light) 100%);
    overflow: hidden;
}

.hero::before {
    content: '';
    position: absolute;
    width: 800px;
    height: 800px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.15) 0%, transparent 70%);
    top: -200px;
    right: -200px;
    border-radius: 50%;
    animation: pulse 8s ease-in-out infinite;
}

.hero::after {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.1) 0%, transparent 70%);
    bottom: -150px;
    left: -150px;
    border-radius: 50%;
    animation: pulse 6s ease-in-out infinite reverse;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); opacity: 0.8; }
    50% { transform: scale(1.1); opacity: 1; }
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero h1 {
    font-size: clamp(2.5rem, 6vw, 4.5rem);
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    color: var(--white);
    letter-spacing: -0.02em;
}

.hero h1 .highlight {
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero .lead {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.8;
    font-weight: 300;
    max-width: 90%;
}

.hero-image-wrapper {
    position: relative;
    z-index: 2;
}

.hero-image-card {
    background: rgba(255, 255, 255, 0.03);
    padding: 2rem;
    border-radius: 32px;
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
    transition: transform 0.5s ease;
}

.hero-image-card:hover {
    transform: translateY(-10px);
}

.hero-image-card img {
    border-radius: 24px;
    width: 100%;
    height: auto;
}

/* ========== BUTTONS ========== */
.btn-modern {
    padding: 16px 40px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 12px;
    border: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-primary-modern {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    box-shadow: 0 10px 30px rgba(14, 165, 233, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(14, 165, 233, 0.5);
    color: var(--white);
}

.btn-dark-modern {
    background: var(--dark);
    color: var(--white);
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.3);
}

.btn-dark-modern:hover {
    background: var(--dark-light);
    transform: translateY(-2px);
    box-shadow: 0 15px 40px rgba(15, 23, 42, 0.5);
    color: var(--white);
}

/* ========== SECTIONS ========== */
.section {
    padding: 120px 0;
    position: relative;
}

.section-light {
    background: var(--white);
}

.section-gray {
    background: var(--light);
}

.section-header {
    text-align: center;
    margin-bottom: 80px;
}

.section-badge {
    display: inline-block;
    padding: 8px 20px;
    background: rgba(14, 165, 233, 0.1);
    color: var(--primary);
    border-radius: 50px;
    font-size: 0.875rem;
    font-weight: 600;
    margin-bottom: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.section-title {
    font-size: clamp(2rem, 4vw, 3.5rem);
    font-weight: 800;
    color: var(--dark);
    margin-bottom: 16px;
    letter-spacing: -0.02em;
}

.section-subtitle {
    font-size: 1.125rem;
    color: var(--gray);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.8;
    font-weight: 300;
}

/* ========== FEATURE CARDS ========== */
.feature-card {
    background: var(--white);
    padding: 48px 32px;
    border-radius: 24px;
    border: 1px solid #E2E8F0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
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
    background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
}

.feature-card:hover::before {
    transform: scaleX(1);
}

.feature-card:hover {
    transform: translateY(-12px);
    box-shadow: 
        0 20px 60px rgba(14, 165, 233, 0.15),
        0 0 0 1px rgba(14, 165, 233, 0.1);
    border-color: transparent;
}

.feature-icon {
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    margin-bottom: 24px;
    font-size: 2rem;
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(-5deg);
}

.feature-icon.icon-primary {
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(56, 189, 248, 0.1) 100%);
    color: var(--primary);
}

.feature-icon.icon-warning {
    background: linear-gradient(135deg, rgba(251, 191, 36, 0.1) 0%, rgba(245, 158, 11, 0.1) 100%);
    color: #F59E0B;
}

.feature-icon.icon-success {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(22, 163, 74, 0.1) 100%);
    color: #22C55E;
}

.feature-card h4 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 12px;
}

.feature-card p {
    color: var(--gray);
    line-height: 1.8;
    margin: 0;
    font-weight: 300;
}

/* ========== STEP CARDS ========== */
.step-card {
    background: var(--white);
    padding: 48px 32px;
    border-radius: 24px;
    border: 1px solid #E2E8F0;
    height: 100%;
    position: relative;
    transition: all 0.3s ease;
}

.step-number {
    width: 56px;
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    color: var(--white);
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 24px;
    box-shadow: 0 10px 30px rgba(14, 165, 233, 0.3);
}

.step-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.1);
    border-color: var(--primary);
}

.step-card:hover .step-number {
    transform: scale(1.1);
    box-shadow: 0 15px 40px rgba(14, 165, 233, 0.5);
}

.step-card h4 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--dark);
    margin-bottom: 12px;
}

.step-card p {
    color: var(--gray);
    line-height: 1.8;
    margin: 0;
    font-weight: 300;
}

/* ========== STATS CARDS ========== */
.stat-card {
    background: var(--white);
    padding: 48px 24px;
    border-radius: 24px;
    text-align: center;
    border: 1px solid #E2E8F0;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.05) 0%, rgba(56, 189, 248, 0.05) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.15);
    border-color: var(--primary);
}

.stat-card:hover::before {
    opacity: 1;
}

.stat-number {
    position: relative;
    font-size: 3.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
    line-height: 1;
}

.stat-label {
    position: relative;
    color: var(--gray);
    font-weight: 500;
    font-size: 1rem;
    margin: 0;
}

/* ========== TESTIMONIALS ========== */
.testimonial-card {
    background: var(--white);
    padding: 40px;
    border-radius: 24px;
    border: 1px solid #E2E8F0;
    height: 100%;
    position: relative;
    transition: all 0.3s ease;
}

.quote-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(56, 189, 248, 0.1) 100%);
    color: var(--primary);
    font-size: 1.5rem;
    margin-bottom: 20px;
}

.testimonial-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(14, 165, 233, 0.1);
    border-color: var(--primary);
}

.testimonial-text {
    color: var(--dark);
    font-size: 1.125rem;
    line-height: 1.8;
    margin: 0;
    font-weight: 300;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #E2E8F0;
}

.author-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--white);
    font-weight: 600;
}

.author-info h5 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0;
}

.author-info p {
    font-size: 0.875rem;
    color: var(--gray);
    margin: 0;
}

/* ========== CTA SECTION ========== */
.cta-section {
    padding: 120px 0;
    background: linear-gradient(180deg, var(--dark) 0%, var(--dark-light) 100%);
    position: relative;
    overflow: hidden;
}

.cta-section::before {
    content: '';
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(14, 165, 233, 0.1) 0%, transparent 70%);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border-radius: 50%;
}

.cta-content {
    position: relative;
    z-index: 2;
    text-align: center;
}

.cta-content h2 {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    color: var(--white);
    margin-bottom: 16px;
}

.cta-content p {
    font-size: 1.125rem;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 32px;
    font-weight: 300;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .hero {
        min-height: auto;
        padding: 100px 0 80px;
    }
    
    .section {
        padding: 80px 0;
    }
    
    .section-header {
        margin-bottom: 60px;
    }
    
    .hero .lead {
        max-width: 100%;
    }
}

/* ========== ANIMATIONS ========== */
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

[data-aos] {
    pointer-events: auto;
}

</style>
@endpush


@section('content')

{{-- HERO SECTION --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content" data-aos="fade-up" data-aos-duration="1000">
                <h1>
                    Sistem Modern <br>
                    <span class="highlight">Menemukan Barang Hilang</span> 🔍
                </h1>
                <p class="lead mb-4">
                    Laporkan kehilangan lengkap dengan foto, lokasi, dan waktu. Sistem membantu mempermudah pencarian dan mempertemukan kembali barang Anda.
                </p>
                <a href="{{ route('user.dashboard') }}" class="btn-modern btn-primary-modern">
                    Mulai Sekarang
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="col-lg-5 offset-lg-1 mt-5 mt-lg-0 hero-image-wrapper" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <div class="hero-image-card">
                    <img src="{{ asset('assets/images/illustration.png') }}" alt="Lost & Found Illustration">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FEATURES SECTION --}}
<section class="section section-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Fitur Unggulan</span>
            <h2 class="section-title">Kenapa Memilih Kami?</h2>
            <p class="section-subtitle">
                Platform modern dengan teknologi terkini untuk membantu Anda menemukan barang hilang dengan cepat dan mudah
            </p>
        </div>

        <div class="row g-4">
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-card">
            <div class="feature-icon icon-primary">
                <i class="bi bi-search"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">travel_explore</span>
            </div>
            <h4>Smart Search</h4>
            <p>Temukan barang berdasarkan lokasi, kategori, dan waktu dengan algoritma pencarian cerdas yang akurat.</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-card">
            <div class="feature-icon icon-warning">
                <i class="bi bi-image"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">image_search</span>
            </div>
            <h4>Upload Foto</h4>
            <p>Percepat proses identifikasi dengan upload foto barang hilang untuk pencocokan visual yang lebih akurat.</p>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-card">
            <div class="feature-icon icon-success">
                <i class="bi bi-shield-check"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">verified_user</span>
            </div>
            <h4>Keamanan Terjamin</h4>
            <p>Data terenkripsi dengan standar keamanan tinggi dan hanya digunakan untuk proses verifikasi.</p>
        </div>
    </div>
</div>

    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="section section-gray">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Cara Kerja</span>
            <h2 class="section-title">3 Langkah Mudah</h2>
            <p class="section-subtitle">
                Proses sederhana dan cepat untuk melaporkan dan menemukan barang hilang Anda
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4>Lapor Kehilangan</h4>
                    <p>Masukkan detail barang, lokasi, dan waktu hilang dengan lengkap untuk memudahkan pencarian.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4>Sistem Memproses</h4>
                    <p>Algoritma kami mencocokkan data dengan laporan lain secara otomatis dan real-time.</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4>Barang Ditemukan</h4>
                    <p>Jika ada kecocokan, Anda dapat langsung menghubungi penemu dan mengambil barang Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATISTICS --}}
<section class="section section-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Statistik</span>
            <h2 class="section-title">Dipercaya Banyak Orang</h2>
            <p class="section-subtitle">
                Bukti nyata kepercayaan dan kesuksesan platform kami
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <p class="stat-label">Laporan Masuk</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-number">200+</div>
                    <p class="stat-label">Barang Ditemukan</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-number">100+</div>
                    <p class="stat-label">Sudah Dikembalikan</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-card">
                    <div class="stat-number">98%</div>
                    <p class="stat-label">Tingkat Kepuasan</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="section section-gray">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-badge">Testimoni</span>
            <h2 class="section-title">Apa Kata Mereka?</h2>
            <p class="section-subtitle">
                Pengalaman nyata dari pengguna yang telah menemukan barang hilang mereka
            </p>
        </div>

        <div class="row g-4">
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="testimonial-card">
            <div class="quote-icon">
                <i class="bi bi-quote"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">chat_bubble</span>
            </div>
            <p class="testimonial-text">
                "Alhamdulillah laptop saya ketemu dalam waktu 2 hari! Sistemnya sangat membantu dan mudah digunakan."
            </p>
            <div class="testimonial-author">
                <div class="author-avatar d-flex flex-column align-items-center justify-content-center">
                    <strong>AR</strong>
                </div>
                <div class="author-info">
                    <h5>Ahmad Rizki</h5>
                    <p>Mahasiswa</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="testimonial-card">
            <div class="quote-icon">
                <i class="bi bi-quote"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">reviews</span>
            </div>
            <p class="testimonial-text">
                "Proses cepat dan admin sangat responsif! Dompet saya yang hilang di kampus langsung ketemu."
            </p>
            <div class="testimonial-author">
                <div class="author-avatar d-flex flex-column align-items-center justify-content-center">
                    <strong>SP</strong>
                </div>
                <div class="author-info">
                    <h5>Siti Putri</h5>
                    <p>Karyawan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="testimonial-card">
            <div class="quote-icon">
                <i class="bi bi-quote"></i>
                <span class="material-symbols-outlined ms-1" style="font-size:22px;">workspace_premium</span>
            </div>
            <p class="testimonial-text">
                "Interface modern dan user-friendly. Sangat membantu untuk menemukan barang hilang di area kampus."
            </p>
            <div class="testimonial-author">
                <div class="author-avatar d-flex flex-column align-items-center justify-content-center">
                    <strong>BW</strong>
                </div>
                <div class="author-info">
                    <h5>Budi Wijaya</h5>
                    <p>Dosen</p>
                </div>
            </div>
        </div>
    </div>
</div>

    </div>
</section>

{{-- CTA SECTION --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2>Siap Menemukan Barang Hilang Anda?</h2>
            <p>Bergabunglah dengan ratusan pengguna yang telah berhasil menemukan barang mereka</p>
            <a href="{{ route('user.dashboard') }}" class="btn-modern btn-primary-modern">
                Mulai Sekarang
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-out',
        once: true,
        offset: 100
    });
</script>
@endpush