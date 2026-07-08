@extends('layout.app')

@section('title','Edit Peminjaman')

@section('content')

<style>

body{
    background:#f3f4f6;
}

.edit-card{

    max-width:900px;

    margin:auto;

    background:#fff;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 15px 35px rgba(0,0,0,.10);

}

.edit-header{

    background:#111;

    color:#fff;

    padding:40px;

}

.edit-header h2{

    font-weight:700;

    margin-bottom:8px;

}

.edit-header p{

    color:#d1d5db;

    margin-bottom:0;

}

.id-box{

    background:#fff;

    color:#111;

    padding:10px 20px;

    border-radius:12px;

    font-weight:700;

}

.form-area{

    padding:40px;

}

.form-label{

    font-weight:600;

    margin-bottom:8px;

}

.form-control,
.form-select{

    border-radius:12px;

    border:2px solid #ddd;

    height:52px;

}

.form-control:focus,
.form-select:focus{

    border-color:#111;

    box-shadow:none;

}

.readonly-box{

    background:#f8f9fa;

}

.info-box{

    background:#f5f5f5;

    border-left:5px solid #111;

    padding:18px;

    border-radius:12px;

    margin-bottom:25px;

}

.btn-update{

    background:#111;

    color:#fff;

    border-radius:12px;

    padding:12px 30px;

    font-weight:600;

}

.btn-update:hover{

    background:#333;

    color:white;

}

.btn-back{

    border-radius:12px;

    padding:12px 30px;

    font-weight:600;

}

.footer-text{

    text-align:center;

    color:#777;

    margin-top:30px;

}

</style>

<div class="edit-card">

    <div class="edit-header d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <h2>

                ✏️ Edit Data Peminjaman

            </h2>

            <p>

                Perbarui informasi peminjaman buku.

            </p>

        </div>

        <div class="id-box">

            ID #{{ $peminjaman->id }}

        </div>

    </div>

    <div class="form-area">

        <div class="info-box">

            Pastikan data peminjam, buku, durasi, dan status sudah benar sebelum melakukan pembaruan data.

        </div>

        <form action="/peminjaman/{{ $peminjaman->id }}" method="POST">

            @csrf

            @method('PUT')

            <div class="mb-4">

                <label class="form-label">

                    Nama Peminjam

                </label>

                <select
                    name="user_id"
                    class="form-select @error('user_id') is-invalid @enderror">

                    @foreach($users as $user)

                    <option
                        value="{{ $user->id }}"
                        {{ old('user_id',$peminjaman->user_id)==$user->id ? 'selected' : '' }}>

                        {{ $user->name }}

                    </option>

                    @endforeach

                </select>

                @error('user_id')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Buku

                </label>

                <select
                    name="buku_id"
                    class="form-select @error('buku_id') is-invalid @enderror">

                    @foreach($bukus as $buku)

                    <option
                        value="{{ $buku->id }}"
                        {{ old('buku_id',$peminjaman->buku_id)==$buku->id ? 'selected' : '' }}>

                        {{ $buku->judul }}

                    </option>

                    @endforeach

                </select>

                @error('buku_id')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Durasi Peminjaman

                </label>

                <input
                    type="number"
                    name="durasi"
                    value="{{ old('durasi',$peminjaman->durasi) }}"
                    class="form-control @error('durasi') is-invalid @enderror">

                @error('durasi')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Biaya

                </label>

                <input
                    type="text"
                    readonly
                    value="Rp {{ number_format($peminjaman->biaya,0,',','.') }}"
                    class="form-control readonly-box">

                <small class="text-muted">

                    Biaya dihitung otomatis berdasarkan durasi peminjaman.

                </small>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Status

                </label>

                <select
                    name="status"
                    class="form-select @error('status') is-invalid @enderror">

                    <option value="Menunggu Konfirmasi"
                        {{ $peminjaman->status=='Menunggu Konfirmasi' ? 'selected':'' }}>

                        Menunggu Konfirmasi

                    </option>

                    <option value="Sedang Dipinjam"
                        {{ $peminjaman->status=='Sedang Dipinjam' ? 'selected':'' }}>

                        Sedang Dipinjam

                    </option>

                    <option value="Sudah Dikembalikan"
                        {{ $peminjaman->status=='Sudah Dikembalikan' ? 'selected':'' }}>

                        Sudah Dikembalikan

                    </option>

                </select>

            </div>

            <button class="btn btn-update">

                💾 Simpan Perubahan

            </button>

            <a
                href="/peminjaman"
                class="btn btn-outline-dark btn-back">

                ← Kembali

            </a>

        </form>

        <div class="footer-text">

            Sistem Informasi Perpustakaan • Universitas Methodist Indonesia

        </div>

    </div>

</div>

@endsection