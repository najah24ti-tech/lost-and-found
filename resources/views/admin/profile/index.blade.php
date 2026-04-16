@extends('layouts.admin')

@section('title', 'Profile Saya')

@section('content')

    <h2 class="fw-bold mb-4 text-black">Profile Admin</h2>

    {{-- NOTIFIKASI SUCCESS --}}
    @if (session('success'))
    <div class="alert alert-dismissible fade show text-center mb-4"
         style="
            background: linear-gradient(135deg, #7e22ce, #9333ea);
            border: none;
            color: #ffffff;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(147,51,234,0.55);
            font-weight: 500;
         "
         role="alert">

        <strong>✔ Berhasil!</strong> {{ session('success') }}

        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="alert"></button>
    </div>
@endif



    <style>
        .profile-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 10px;
            padding-bottom: 40px;
        }

        .profile-card {
            width: 100%;
            max-width: 650px;
            background: rgba(88, 28, 135, 0.25);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            padding: 45px 35px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
            color: #f3e8ff;
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.6s ease;
        }

        .profile-card::before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            background: radial-gradient(circle, rgba(147, 51, 234, 0.18), transparent);
            border-radius: 50%;
            top: -60px;
            left: -60px;
            filter: blur(45px);
        }

        .profile-card::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.15), transparent);
            border-radius: 50%;
            bottom: -40px;
            right: -20px;
            filter: blur(40px);
        }

        .profile-avatar {
            transition: 0.35s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.08) translateY(-3px);
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.25);
        }

        .profile-name {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .profile-email {
            font-size: 15px;
            opacity: 0.8;
            letter-spacing: 0.3px;
        }

        .btn-modern {
            background: linear-gradient(135deg, #9333ea, #7e22ce);
            border: none;
            padding: 12px 26px;
            font-weight: 600;
            border-radius: 14px;
            transition: 0.25s ease;
            color: white;
            font-size: 15px;
        }

        .btn-modern:hover {
            background: linear-gradient(135deg, #a855f7, #9333ea);
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(147, 51, 234, 0.45);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="profile-wrapper">
        <div class="profile-card text-center">

            <img src="{{ $admin->avatar
                ? asset('storage/' . $admin->avatar)
                : 'https://ui-avatars.com/api/?name=' . urlencode($admin->name) }}"
                width="135" height="135" class="rounded-circle mb-3 profile-avatar" style="object-fit: cover;">

            <h3 class="profile-name">{{ $admin->name }}</h3>
            <p class="profile-email">{{ $admin->email }}</p>

            <a href="{{ route('admin.profile.edit') }}" class="btn-modern mt-4 d-inline-block">
                Edit Profile
            </a>

        </div>
    </div>

    {{-- AUTO HIDE NOTIFIKASI --}}
    <script>
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>

@endsection
