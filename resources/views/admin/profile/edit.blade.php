@extends('layouts.admin')

@section('title', 'Edit Profile')

@section('content')

<h2 class="fw-bold mb-4 text-black">Edit Profile Saya</h2>

<style>
    .profile-edit-wrapper {
        display: flex;
        justify-content: center;
        padding-top: 10px;
        padding-bottom: 40px;
    }

    .profile-edit-card {
        width: 100%;
        max-width: 650px;
        background: rgba(88, 28, 135, 0.25);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 40px 35px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.35);
        color: #f3e8ff;
        animation: fadeUp 0.6s ease;
        position: relative;
        overflow: hidden;
    }

    /* Ambient glow */
    .profile-edit-card::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        background: radial-gradient(circle, rgba(147,51,234,0.18), transparent);
        border-radius: 50%;
        top: -60px;
        left: -60px;
        filter: blur(50px);
    }

    .profile-edit-card::after {
        content: "";
        position: absolute;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(168,85,247,0.15), transparent);
        border-radius: 50%;
        bottom: -40px;
        right: -20px;
        filter: blur(40px);
    }

    .edit-avatar {
        transition: 0.35s ease;
    }
    .edit-avatar:hover {
        transform: scale(1.06) translateY(-2px);
        box-shadow: 0 0 25px rgba(255,255,255,0.25);
    }

    .form-label {
        font-weight: 600;
        margin-bottom: 6px;
        letter-spacing: 0.4px;
    }

    .form-control {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        color: #f3e8ff;
        border-radius: 10px;
        padding: 10px 14px;
    }

    .form-control:focus {
        background: rgba(255,255,255,0.13);
        border-color: #c084fc;
        box-shadow: 0 0 0 3px rgba(192,132,252,0.25);
        color: white;
    }

    /* Button modern */
    .btn-update {
        background: linear-gradient(135deg, #9333ea, #7e22ce);
        border: none;
        padding: 12px 26px;
        font-size: 15px;
        font-weight: 600;
        border-radius: 14px;
        color: white;
        transition: 0.25s ease;
    }

    .btn-update:hover {
        background: linear-gradient(135deg, #a855f7, #9333ea);
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(147,51,234,0.45);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="profile-edit-wrapper">
    <div class="profile-edit-card">

        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="text-center mb-4">
                <img src="{{ $admin->avatar ? asset('storage/'.$admin->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($admin->name) }}"
                     width="120" height="120"
                     class="rounded-circle edit-avatar"
                     style="object-fit: cover;">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Baru (opsional)</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
            </div>

            <button class="btn-update w-100 mt-3">Update Profil</button>
        </form>

    </div>
</div>

@endsection
