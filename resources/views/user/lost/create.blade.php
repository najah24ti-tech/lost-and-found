@extends('user.layout')

@section('content')

<style>
    body{
        background:#f3f6ff;
    }

    .form-wrapper{
        width:100%;
        max-width:1050px;
        margin:auto;
        padding:35px 20px;
    }

    .form-title{
        font-size:35px;
        font-weight:900;
        color:#0d2b78;
        letter-spacing:.6px;
        display:flex;
        align-items:center;
        gap:12px;
        border-left:6px solid #1f43ee;
        padding-left:10px;
    }

    .form-title i{
        color:#1f43ee;
        font-size:30px;
    }

    /** CARD CONTAINER MODERN **/
    .form-card{
        background:#fff;
        padding:35px;
        border-radius:24px;
        border:1px solid #dce6ff;
        box-shadow:0 8px 25px rgba(0,40,125,.18);
        transition:.3s;
    }
    .form-card:hover{
        transform:scale(1.01);
        box-shadow:0 14px 38px rgba(0,53,163,.28);
    }

    label{
        font-weight:700;
        color:#0e1f53;
        font-size:15px;
    }

    .form-control{
        border-radius:14px;
        border:1.6px solid #cdd9ff;
        padding:13px 14px;
        font-size:15px;
        transition:.25s;
    }
    .form-control:focus{
        border-color:#2d4dff;
        box-shadow:0 0 8px rgba(0,64,200,.25);
    }

    textarea{
        resize:none;
    }

    /** BUTTON ULTRA PREMIUM **/
    .submit-btn{
        background:linear-gradient(135deg,#1a3df5,#416dff);
        border:none;
        padding:14px 22px;
        font-size:17px;
        font-weight:700;
        border-radius:14px;
        width:100%;
        margin-top:5px;
        color:white;
        transition:.25s;
    }
    .submit-btn:hover{
        transform:scale(1.03);
        background:linear-gradient(135deg,#1633d9,#375fff);
        box-shadow:0 10px 30px rgba(50,80,255,.35);
    }

</style>

<div class="form-wrapper">

    <h2 class="form-title mb-4">
        <i class="bi bi-pencil-square"></i> FORM PENGAJUAN KEHILANGAN BARANG
    </h2>

    <div class="form-card">

        {{-- FORM — logika tidak diubah hanya UI --}}
        <form action="{{ route('lost.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4">

                <div class="col-md-6">
                    <label>Nama Barang</label>
                    <input type="text" name="item_name" class="form-control" required placeholder="Contoh: Dompet Hitam">
                </div>

                <div class="col-md-6">
                    <label>Lokasi Kehilangan</label>
                    <input type="text" name="location" class="form-control" required placeholder="Contoh: Area Parkir B">
                </div>

                <div class="col-md-6">
                    <label>Tanggal Kehilangan</label>
                    <input type="date" name="lost_date" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label>Nomor HP</label>
                    <input type="text" name="phone" class="form-control" required placeholder="Contoh: 08123456789">
                </div>

                <div class="col-12">
                    <label>Deskripsi Barang</label>
                    <textarea name="description" class="form-control" rows="4" required 
                    placeholder="Tuliskan ciri-ciri barang, warna, karakteristik unik, dll..."></textarea>
                </div>

                <div class="col-12">
                    <label>Upload Foto Barang (Opsional)</label>
                    <input type="file" name="photo" class="form-control">
                </div>

            </div>

            <button class="submit-btn mt-4">Kirim Pengajuan</button>

        </form>

    </div>
</div>

@endsection
