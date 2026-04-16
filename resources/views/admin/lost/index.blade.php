@extends('layouts.admin')

@section('title', 'Daftar Kehilangan')

@section('content')

<h2 class="fw-bold mb-4 text-black">📦 Daftar Kehilangan Barang</h2>

<style>
    /* CARD WRAPPER */
    .lost-card {
        background: rgba(88, 28, 135, 0.25);
        backdrop-filter: blur(14px);
        border-radius: 16px;
        padding: 25px;
        border: 1px solid rgba(255,255,255,0.08);
        box-shadow: 0 10px 35px rgba(0,0,0,0.3);
        animation: fadeTable 0.6s ease;
    }

    @keyframes fadeTable {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* TABLE STYLE */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .modern-table thead tr th {
        background: linear-gradient(135deg, #4c1d95, #6d28d9);
        color: white;
        padding: 14px;
        border: none;
        font-weight: 600;
        text-align: left;
        font-size: 14px;
    }

    .modern-table tbody tr {
        background: rgba(255,255,255,0.07);
        color: #720be0;
        transition: 0.25s ease;
    }

    .modern-table tbody tr:hover {
        background: rgba(255,255,255,0.12);
        transform: scale(1.01);
    }

    .modern-table td {
        padding: 14px;
        vertical-align: middle;
        font-size: 14px;
    }

    .badge-modern {
        padding: 6px 12px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 12px;
    }

    .btn-action {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        transition: 0.2s ease;
        border: none;
    }

    .btn-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(255,255,255,0.2);
    }

    .paginate-modern {
        color: white;
    }

    .paginate-modern .page-link {
        background: rgba(255,255,255,0.08);
        border: none;
        color: #735098;
        font-weight: 600;
    }

    .paginate-modern .page-link:hover {
        background: rgba(255,255,255,0.15);
    }

    .paginate-modern .active .page-link {
        background: #7e22ce !important;
        border: none;
    }
</style>


@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="lost-card">

    <table class="modern-table">

        <thead>
            <tr>
                <th>Barang</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Status</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($losts as $lost)
                <tr>
                    <td>{{ $lost->item_name }}</td>
                    <td>{{ $lost->location }}</td>
                    <td>{{ $lost->lost_date }}</td>

                    <td>
                        {{ $lost->user->name }} <br>
                        <small class="opacity-75">{{ $lost->phone }}</small>
                    </td>

                    <td>
                        <span class="badge-modern {{ $lost->status == 'pending' ? 'bg-warning text-dark' : 'bg-success text-white' }}">
                            {{ ucfirst($lost->status) }}
                        </span>
                    </td>

                    <td>
                        @if ($lost->status == 'pending')

                            <form action="{{ route('admin.losts.accept', $lost->id) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                <button class="btn-action btn-success btn-sm">Accept</button>
                            </form>

                            <form action="{{ route('admin.losts.reject', $lost->id) }}"
                                  method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin reject?')">
                                @csrf
                                <button class="btn-action btn-danger btn-sm">Reject</button>
                            </form>

                        @else
                            <span class="badge-modern bg-info text-dark">Sudah Diproses</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>


<div class="mt-3 paginate-modern">
    {{ $losts->links() }}
</div>

@endsection
