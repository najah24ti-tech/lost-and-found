@extends('layouts.admin')

@section('title', 'Manajemen Akun')

@section('content')

<style>
    /* ===== Global Modern Style ===== */
    body {
        background: #eef2f7 !important;
    }

    h1, h5 {
        letter-spacing: -.5px;
    }

    /* ===== Glass Card ===== */
    .glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        border-radius: 22px;
        padding: 28px;
        border: 1px solid rgba(255, 255, 255, .4);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transition: 0.25s ease;
    }
    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    /* ===== Floating Add Button ===== */
    .add-btn {
        border-radius: 50px;
        padding: 12px 30px;
        font-weight: 700;
        font-size: 14px;
        background: linear-gradient(135deg, #007bff, #00d1ff);
        border: none;
        color: rgb(0, 0, 0) !important;
        box-shadow: 0 6px 15px rgba(0, 140, 255, 0.3);
        transition: 0.3s;
    }
    .add-btn:hover {
        box-shadow: 0 10px 22px rgba(0, 140, 255, 0.4);
        transform: translateY(-2px);
    }

    /* ===== Search Input ===== */
    .search-modern {
        border-radius: 40px !important;
        padding-left: 18px !important;
        height: 46px;
        background: #f6f8fb;
        border: 1px solid #d8e1ec;
        transition: .2s;
    }
    .search-modern:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, .2);
    }

    /* ===== Table ===== */
    .table-modern thead {
        background: #ffffff;
        border-bottom: 2px solid #e2e8f0;
        font-size: 14px;
        letter-spacing: .3px;
    }

    .table-modern tbody tr {
        transition: 0.15s;
    }
    .table-modern tbody tr:hover {
        background: rgba(0, 123, 255, 0.08);
        transform: scale(1.005);
    }

    /* Role badge */
    .role-pill {
        padding: 7px 18px;
        border-radius: 40px;
        font-size: 12px;
        font-weight: 700;
    }

    /* Pagination Buttons */
    .pg-btn {
        border-radius: 40px;
        padding: 8px 22px;
    }

</style>

<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size: 34px;">👥 Manajemen Akun</h1>
            <p class="text-muted">Atur pengguna dengan antarmuka super modern dan ringan.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="add-btn">
            + Tambah Akun
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success glass-card mt-2">{{ session('success') }}</div>
    @endif

    <!-- Search & Filter Card -->
    <div class="glass-card mb-4">

        <h5 class="fw-bold mb-3">🔍 Pencarian & Filter</h5>

        <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3">

            <div class="col-md-5">
                <label class="fw-semibold">Cari Nama / Email</label>
                <input type="text" name="search"
                       class="form-control search-modern shadow-sm"
                       placeholder="Ketik untuk mencari..."
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <label class="fw-semibold">Pilih Role</label>
                <select name="role" class="form-select search-modern shadow-sm">
                    <option value="">Semua</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <label>&nbsp;</label>
                <button class="btn btn-primary pg-btn">Terapkan</button>
            </div>

            <div class="col-md-2 d-grid">
                <label>&nbsp;</label>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary pg-btn">Reset</a>
            </div>

        </form>

    </div>

    <!-- Table -->
    <div class="glass-card">

        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Password</th>
                        <th>Dibuat</th>
                        <th style="width:150px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">
                            {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
                        </td>

                        <td class="fw-bold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="role-pill bg-info text-white">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="text-muted text-monospace text-truncate"
                            style="max-width: 200px;"
                            title="{{ $user->password }}">
                            {{ substr($user->password, 0, 15) . '...' }}
                        </td>

                        <td>{{ $user->created_at->format('d M Y') }}</td>

                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="btn btn-warning btn-sm pg-btn px-3">
                                Edit
                            </a>

                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                  method="POST" onsubmit="return confirm('Hapus akun ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm pg-btn px-3">Hapus</button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i>Tidak ada data ditemukan.</i>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center p-3">

            @php
                $start = ($users->currentPage() - 1) * $users->perPage() + 1;
                $end = min($users->currentPage() * $users->perPage(), $users->total());
            @endphp

            <small class="text-muted">
                Menampilkan {{ $start }} - {{ $end }} dari {{ $users->total() }}
            </small>

            <div class="d-flex gap-3">

                @if ($users->onFirstPage())
                    <span class="btn btn-secondary pg-btn disabled">Prev</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}" class="btn btn-primary pg-btn">Prev</a>
                @endif

                <span class="text-muted small">
                    Hal. {{ $users->currentPage() }} / {{ $users->lastPage() }}
                </span>

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="btn btn-primary pg-btn">Next</a>
                @else
                    <span class="btn btn-secondary pg-btn disabled">Next</span>
                @endif

            </div>
        </div>

    </div>

</div>

@endsection
