@extends('layouts.admin')

@section('title', 'Tambah Akun Baru')

@section('content')

<div class="container-fluid p-4">

    <h2 class="fw-bold mb-4">Tambah Akun Baru</h2>

    <div class="card shadow-sm rounded-4 border-0 p-4">

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="name" class="form-control rounded-pill"
                       required value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control rounded-pill"
                       required value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control rounded-pill" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select rounded-pill" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button class="btn btn-primary rounded-pill px-4">Simpan Akun</button>
            <a href="{{ route('admin.users.index') }}"
               class="btn btn-secondary rounded-pill px-4 ms-2">Batal</a>

        </form>

    </div>

</div>

@endsection
