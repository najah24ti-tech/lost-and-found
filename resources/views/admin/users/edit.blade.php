@extends('layouts.admin')

@section('title', 'Edit Akun')

@section('content')

<div class="container-fluid p-4">

    <h2 class="fw-bold mb-4">Edit Akun</h2>

    <div class="card shadow-sm rounded-4 border-0 p-4">

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="name" class="form-control rounded-pill"
                       required value="{{ old('name', $user->name) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control rounded-pill"
                       required value="{{ old('email', $user->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Password
                    <small class="text-muted">(Kosongkan jika tidak ingin diganti)</small>
                </label>
                <input type="password" name="password" class="form-control rounded-pill">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select rounded-pill" required>
                    <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                </select>
            </div>

            <button class="btn btn-primary rounded-pill px-4">Update Akun</button>
            <a href="{{ route('admin.users.index') }}"
               class="btn btn-secondary rounded-pill px-4 ms-2">Batal</a>

        </form>

    </div>

</div>

@endsection
