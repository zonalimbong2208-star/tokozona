@extends('layout.app')

@section('title','Form Peminjaman')

@section('content')

<style>
    .borrow-card {
        max-width: 900px;
        margin: auto;
        background: #ffffff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .08);
    }

    .borrow-header {
        background: #111;
        color: #fff;
        padding: 35px 40px;
    }

    .borrow-header h2 {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
    }

    .borrow-header p {
        margin-top: 8px;
        margin-bottom: 0;
        color: #d1d5db;
    }

    .borrow-body {
        padding: 40px;
    }

    label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #222;
    }

    .form-control,
    .form-select {
        border: 2px solid #ddd;
        border-radius: 12px;
        padding: 14px;
        transition: .3s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #000;
        box-shadow: none;
    }

    .info-card {
        background: #f8f8f8;
        border-left: 5px solid #000;
        border-radius: 12px;
        padding: 18px;
    }

    .info-card h5 {
        font-weight: 700;
        margin-bottom: 12px;
    }

    .info-card ul {
        margin-bottom: 0;
    }

    .btn-pinjam {
        background: #000;
        color: #fff;
        border: none;
        padding: 13px 28px;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-pinjam:hover {
        background: #222;
        color: #fff;
    }

    .btn-kembali {
        background: #fff;
        color: #000;
        border: 2px solid #000;
        padding: 13px 28px;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-kembali:hover {
        background: #000;
        color: #fff;
    }

    .form-icon {
        width: 70px;
        height: 70px;
        background: #000;
        color: #fff;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        margin: auto auto 25px;
    }
</style>

<div class="container py-5">

    <div class="borrow-card">

        <div class="borrow-header text-center">

            <h2>Form Peminjaman Buku</h2>

            <p>
                Lengkapi data berikut untuk melakukan peminjaman buku.
            </p>

        </div>

        <div class="borrow-body">

            @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

            @endif

            @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif

            <form action="{{ route('peminjaman.store') }}" method="POST">

                @csrf

                <div class="mb-4">

                    <label>Pilih Buku</label>

                    <select
                        name="buku_id"
                        class="form-select @error('buku_id') is-invalid @enderror">

                        <option value="">-- Pilih Buku --</option>

                        @foreach($bukus as $buku)

                        <option
                            value="{{ $buku->id }}"
                            {{ old('buku_id',request('buku'))==$buku->id ? 'selected' : '' }}>

                            {{ $buku->judul }} | Stok : {{ $buku->stok }}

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

                    <label>Durasi Peminjaman (Hari)</label>

                    <input
                        type="number"
                        name="durasi"
                        min="1"
                        value="{{ old('durasi',3) }}"
                        class="form-control @error('durasi') is-invalid @enderror">

                    @error('durasi')

                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>

                    @enderror

                </div>

                <div class="info-card mb-4">

                    <h5>Peraturan Peminjaman</h5>

                    <ul>

                        <li>Masa peminjaman normal adalah 3 hari.</li>

                        <li>Denda Rp2.000 per hari apabila melebihi batas.</li>

                        <li>Status awal adalah <b>Menunggu Konfirmasi</b>.</li>

                        <li>Stok buku akan otomatis berkurang setelah peminjaman berhasil.</li>

                    </ul>

                </div>

                <div class="d-flex gap-3">

                    <button
                        type="submit"
                        class="btn btn-pinjam">

                        Pinjam Buku

                    </button>

                    <a
                        href="{{ route('buku.index') }}"
                        class="btn btn-kembali">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection