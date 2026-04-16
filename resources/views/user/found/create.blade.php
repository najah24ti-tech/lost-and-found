@extends('user.layout')

@section('content')

<style>
    body{
        background:#f2f6ff;
    }

    .form-wrapper{
        width:100%;
        max-width:1050px;
        margin:auto;
        padding:35px 20px;
    }

    .found-title{
        font-size:35px;
        font-weight:900;
        color:#0c2a85;
        display:flex;
        align-items:center;
        gap:12px;
        text-transform:uppercase;
        letter-spacing:.6px;
        border-left:6px solid #204aff;
        padding-left:12px;
    }
    .found-title i{
        font-size:30px;
        color:#204aff;
    }

    .form-card{
        background:white;
        border-radius:25px;
        padding:40px 32px;
        border:1px solid #d9e3ff;
        box-shadow:0 10px 30px rgba(0,52,200,.20);
        transition:.3s ease;
    }
    .form-card:hover{
        transform:scale(1.015);
        box-shadow:0 15px 45px rgba(0,60,200,.32);
    }

    label{
        font-weight:700;
        color:#102259;
        margin-bottom:4px;
        font-size:15px;
    }

    .form-control{
        border-radius:14px;
        border:1.6px solid #c9d6ff;
        padding:13px 14px;
        font-size:15px;
        transition:.25s;
    }
    .form-control:focus{
        border-color:#2d47ff;
        box-shadow:0 0 9px rgba(0,65,255,.28);
    }

    textarea{ resize:none; }

    .btn-submit{
        width:100%;
        background:linear-gradient(135deg,#2452ff,#4d78ff);
        color:white;
        padding:14px;
        font-weight:800;
        border-radius:14px;
        font-size:17px;
        border:none;
        transition:.28s;
        letter-spacing:.3px;
    }
    .btn-submit:hover{
        transform:scale(1.03);
        background:linear-gradient(135deg,#1e43d6,#3f6bff);
        box-shadow:0 10px 32px rgba(0,60,255,.35);
    }
</style>


<div class="form-wrapper">

    <h2 class="found-title mb-5">
        <i class="bi bi-archive-fill"></i> Form Pengajuan Penemuan Barang
    </h2>

    <div class="form-card">

        {{-- FORM — logika tidak diubah, UI ditingkatkan --}}
        <form action="{{ route('found.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">
                
                <div class="col-md-6">
                    <label>Nama Barang</label>
                    <input type="text" name="item_name" class="form-control" required placeholder="Contoh: Jam Tangan Casio">
                </div>

                <div class="col-md-6">
                    <label>Lokasi Penemuan</label>
                    <input type="text" name="location" class="form-control" required placeholder="Contoh: Lobi Utama Gedung C">
                </div>

                <div class="col-md-6">
                    <label>Tanggal Penemuan</label>
                    <input type="date" name="found_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Nomor HP Penemu</label>
                    <input type="text" name="phone" class="form-control" required placeholder="Contoh: 081234567890">
                </div>

                <div class="col-12">
                    <label>Deskripsi Barang</label>
                    <textarea name="description" class="form-control" rows="4" required 
                    placeholder="Ciri barang, warna, kondisi, merk, keterangan tambahan..."></textarea>
                </div>

                <div class="col-12">
                    <label>Upload Foto Barang (Opsional)</label>
                    <input type="file" name="photo" class="form-control">
                </div>

            </div>

            <button class="btn-submit mt-4">Kirim Pengajuan</button>

        </form>

    </div>

</div>

@endsection
