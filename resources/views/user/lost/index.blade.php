@extends('user.layout')

@section('content')

<style>
    .page-title {
        font-weight: 700;
        font-size: 28px;
    }

    .lost-table thead th {
        background: linear-gradient(90deg, #0d6efd, #4dabf7);
        color: white;
        text-align: center;
    }

    .lost-table tbody tr {
        transition: .25s ease;
    }

    .lost-table tbody tr:hover {
        background-color: rgba(13,110,253,0.08);
        transform: scale(1.01);
    }

    .table-container {
        border-radius: 14px;
        overflow: hidden;
    }

    .photo-thumb {
        transition: .3s ease;
        cursor: pointer;
        border-radius: 10px;
    }

    .photo-thumb:hover {
        transform: scale(1.15);
        box-shadow: 0 6px 25px rgba(0,0,0,0.25);
    }

    .info-box {
        background: #f8faff;
        padding: 18px 22px;
        border-left: 5px solid #0d6efd;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .pagination li a {
        border-radius: 8px !important;
    }
</style>

<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title">📄 Daftar Barang Hilang</h3>
        <a href="/lost/create" class="btn btn-primary shadow-sm px-4 fw-semibold">
            + Laporkan Barang
        </a>
    </div>

    {{-- INFO BAR --}}
    <div class="info-box shadow-sm">
        <strong>ℹ Informasi:</strong> Berikut daftar laporan kehilangan barang yang telah diajukan pengguna.
        Klik foto untuk memperbesar dan melihat detail visual barang yang hilang.
    </div>

    {{-- FILTER & SEARCH --}}
    <div class="card shadow-sm mb-3 border-0">
        <div class="card-body">

            <form method="GET" action="{{ route('lost.index') }}" class="row g-3">

                {{-- Search --}}
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama barang..."
                        value="{{ request('search') }}">
                </div>

                {{-- Filter Lokasi --}}
                <div class="col-md-4">
                    <select name="location" class="form-select">
                        <option value="">-- Filter Lokasi --</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                {{ $loc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tanggal --}}
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control"
                        value="{{ request('date') }}">
                </div>

                <div class="col-md-1 d-grid">
                    <button class="btn btn-primary">Cari</button>
                </div>

            </form>

        </div>
    </div>

    {{-- TABLE SECTION --}}
    <div class="card shadow-lg border-0 mt-3">
        <div class="card-body">

            <div class="table-responsive table-container">
                <table class="table lost-table align-middle table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Lokasi</th>
                            <th>Tanggal Hilang</th>
                            <th>Deskripsi</th>
                            <th>Nama Pengaju</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Foto</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($losts as $lost)
                        <tr>
                            <td class="fw-semibold">{{ $lost->item_name }}</td>
                            <td>{{ $lost->location }}</td>
                            <td>{{ $lost->lost_date }}</td>
                            <td style="max-width:300px">{{ $lost->description }}</td>
                            <td>{{ $lost->user->name }}</td>
                            <td>{{ $lost->user->email }}</td>
                            <td>{{ $lost->phone ?? '-' }}</td>

                            <td class="text-center">
                                @if($lost->photo)
                                    <a href="{{ asset('storage/'.$lost->photo) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$lost->photo) }}"
                                        width="80" class="photo-thumb shadow-sm border">
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Tidak ada data ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- PAGINATION TAMBAHAN DI BAWAH --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $losts->appends(request()->query())->links() }}
    </div>

</div>

@endsection
