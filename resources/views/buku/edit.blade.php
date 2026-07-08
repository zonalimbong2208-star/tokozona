@extends('layout.app')

@section('title','Edit Buku')

@section('content')

<style>

body{
    background:#f5f5f5;
}

.book-card{

    max-width:950px;

    margin:auto;

    background:#fff;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 15px 40px rgba(0,0,0,.12);

}

.book-header{

    background:#111;

    color:white;

    padding:45px;

}

.book-header h2{

    margin:0;

    font-weight:700;

}

.book-header p{

    margin-top:10px;

    color:#d6d6d6;

}

.book-body{

    padding:40px;

}

.section-title{

    border-left:5px solid #000;

    padding-left:12px;

    font-size:18px;

    font-weight:700;

    margin-bottom:30px;

}

.form-label{

    font-weight:600;

}

.form-control{

    height:52px;

    border-radius:12px;

    border:2px solid #ddd;

}

textarea.form-control{

    height:auto;

}

.form-control:focus{

    border-color:#000;

    box-shadow:none;

}

.preview-box{

    text-align:center;

    border:2px dashed #ccc;

    border-radius:15px;

    padding:20px;

    background:#fafafa;

}

.preview{

    width:200px;

    border-radius:15px;

    box-shadow:0 10px 20px rgba(0,0,0,.15);

}

.btn-update{

    background:#000;

    color:white;

    border-radius:12px;

    padding:12px 28px;

    font-weight:600;

}

.btn-update:hover{

    background:#333;

    color:white;

}

.btn-back{

    border-radius:12px;

    padding:12px 28px;

    font-weight:600;

}

</style>

<div class="book-card">

    <div class="book-header">

        <h2>✏️ Edit Buku</h2>

        <p>

            Perbarui informasi buku yang ada di perpustakaan.

        </p>

    </div>

    <div class="book-body">

        <div class="section-title">

            Informasi Buku

        </div>

        <form action="{{ url('/buku/'.$buku->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Judul Buku

                    </label>

                    <input
                        type="text"
                        name="judul"
                        value="{{ old('judul',$buku->judul) }}"
                        class="form-control @error('judul') is-invalid @enderror">

                    @error('judul')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Pengarang

                    </label>

                    <input
                        type="text"
                        name="pengarang"
                        value="{{ old('pengarang',$buku->pengarang) }}"
                        class="form-control @error('pengarang') is-invalid @enderror">

                    @error('pengarang')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Tahun Terbit

                    </label>

                    <input
                        type="number"
                        name="tahun_terbit"
                        value="{{ old('tahun_terbit',$buku->tahun_terbit) }}"
                        class="form-control @error('tahun_terbit') is-invalid @enderror">

                    @error('tahun_terbit')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Stok Buku

                    </label>

                    <input
                        type="number"
                        name="stok"
                        min="0"
                        value="{{ old('stok',$buku->stok) }}"
                        class="form-control @error('stok') is-invalid @enderror">

                    @error('stok')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Sinopsis Buku

                </label>

                <textarea
                    name="sinopsis"
                    rows="6"
                    class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis',$buku->sinopsis) }}</textarea>

                @error('sinopsis')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror

            </div>

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Sampul Saat Ini

                    </label>

                    <div class="preview-box">

                        @if($buku->sampul_buku)

                            <img
                                src="{{ asset('storage/'.$buku->sampul_buku) }}"
                                class="preview">

                        @else

                            <p class="text-muted mb-0">

                                Belum ada sampul.

                            </p>

                        @endif

                    </div>

                </div>

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Ganti Sampul Buku

                    </label>

                    <input
                        type="file"
                        name="sampul_buku"
                        class="form-control @error('sampul_buku') is-invalid @enderror">

                    @error('sampul_buku')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror

                </div>

            </div>

            <button class="btn btn-update">

                💾 Update Buku

            </button>

            <a href="{{ url('/buku') }}"
               class="btn btn-outline-dark btn-back">

                ← Kembali

            </a>

        </form>

    </div>

</div>

@endsection