@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('content')
<style>
    .page-header {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .notif-card {
        border-radius: 18px;
        padding: 20px;
        background: #ffffff;
        transition: 0.25s ease;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
    }

    .notif-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.10);
    }

    .notif-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        box-shadow: 0 4px 12px rgba(78,115,223,0.4);
    }

    .notif-message {
        font-size: 16px;
        font-weight: 500;
        color: #2b2b2b;
    }

    .notif-time {
        font-size: 13px;
        font-weight: 400;
        color: #6c757d;
    }

    .empty-box {
        padding: 60px;
        border-radius: 20px;
        background: #ffffff;
        text-align: center;
        color: #777;
        box-shadow: 0 6px 30px rgba(0,0,0,0.06);
    }
</style>

<div class="container">

    <!-- HEADER -->
    <div class="page-header mb-4">
        <h2 class="fw-bold mb-1">🔔 Notifikasi Aktivitas Admin</h2>
        <p class="text-muted mb-0">Pantau semua aktivitas login admin secara real-time.</p>
    </div>

    <!-- CONTENT -->
    @if($notifications->isEmpty())
        <div class="empty-box">
            <h4 class="fw-bold mb-3">Tidak Ada Notifikasi</h4>
            <p class="mb-0">Semua aktivitas admin akan tampil di sini.</p>
        </div>
    @else

        <div class="d-flex flex-column gap-3">

            @foreach ($notifications as $notif)

                <div class="notif-card d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">

                        <div class="notif-icon">
                            <i class="bi bi-bell-fill"></i>
                        </div>

                        <div>
                            <div class="notif-message">{{ $notif->message }}</div>
                            <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>
@endsection
