@extends('user.layout')

@section('content')

<style>
    .page-title {
        font-size: 28px;
        font-weight: 800;
    }

    .found-table thead th {
        background: linear-gradient(90deg, #0d6efd, #4dabf7);
        color: #fff;
        text-align: center;
    }

    .found-table tbody tr {
        transition: .25s ease;
    }
    .found-table tbody tr:hover {
        background-color: rgba(13,110,253,0.08);
        transform: scale(1.01);
    }

    .photo-thumb {
        transition: .3s ease-out;
        cursor: pointer;
        border-radius: 10px;
    }
    .photo-thumb:hover {
        transform: scale(1.15);
        box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    }

    .info-card {
        background: #f8faff;
        padding: 18px 22px;
        border-left: 5px solid #0d6efd;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .table-wrapper {
        border-radius: 14px;
        overflow: hidden;
    }

    .pagination li a {
        border-radius: 8px !important;
    }
</style>


<div class="container py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title">📦 Daftar Penemuan Barang</h3>
        <a href="/found/create" class="btn btn-primary shadow-sm px-4 fw-semibold">
            + Laporkan Penemuan
        </a>
    </div>

    {{-- INFO --}}
    <div class="info-card shadow-sm">
        <b>ℹ Informasi:</b> Berikut daftar barang yang ditemukan pengguna.
        Anda dapat mencari dan memfilter berdasarkan lokasi dan tanggal.
    </div>

    {{-- FILTER & SEARCH --}}
    <div class="card shadow-sm mb-3 border-0">
        <div class="card-body">

            <form method="GET" action="{{ route('found.index') }}" class="row g-3">

                {{-- search --}}
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama barang..."
                        value="{{ request('search') }}">
                </div>

                {{-- lokasi --}}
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

                {{-- tanggal --}}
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

    {{-- TABEL --}}
    <div class="card shadow-lg border-0 mt-3">
        <div class="card-body">

            <div class="table-responsive table-wrapper">
                <table class="table found-table align-middle table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Lokasi</th>
                            <th>Tanggal Ditemukan</th>
                            <th>Deskripsi</th>
                            <th>Nama Penemu</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Foto</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($founds as $found)
                        <tr>
                            <td class="fw-bold">{{ $found->item_name }}</td>
                            <td>{{ $found->location }}</td>
                            <td>{{ $found->found_date }}</td>
                            <td style="max-width:300px">{{ $found->description }}</td>

                            <td>{{ $found->user->name }}</td>
                            <td>{{ $found->user->email }}</td>
                            <td>{{ $found->phone ?? '-' }}</td>

                            <td class="text-center">
                                @if($found->photo)
                                    <a href="{{ asset('storage/'.$found->photo) }}" target="_blank">
                                        <img src="{{ asset('storage/'.$found->photo) }}"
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
                {{-- PAGINATION --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $founds->appends(request()->query())->links() }}
            </div>

</div>

@endsection
