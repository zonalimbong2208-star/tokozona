@extends('layout.app')

@section('title','Tambah Buku')

@section('content')

<style>

body{
    background:#f5f5f5;
}

.book-card{
    max-width:900px;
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

    font-weight:700;

    margin-bottom:10px;

}

.book-header p{

    margin:0;

    color:#d5d5d5;

}

.book-body{

    padding:40px;

}

.form-label{

    font-weight:600;

    margin-bottom:8px;

}

.form-control{

    border-radius:12px;

    border:2px solid #ddd;

    height:52px;

}

textarea.form-control{

    height:auto;

}

.form-control:focus{

    border-color:#000;

    box-shadow:none;

}

.input-group-text{

    background:#111;

    color:white;

    border:none;

    border-radius:12px 0 0 12px;

}

.btn-save{

    background:#000;

    color:white;

    border-radius:12px;

    padding:12px 30px;

    font-weight:600;

}

.btn-save:hover{

    background:#2f2f2f;

    color:white;

}

.btn-back{

    border-radius:12px;

    padding:12px 30px;

    font-weight:600;

}

.section-title{

    font-size:18px;

    font-weight:700;

    margin-bottom:25px;

    border-left:5px solid #000;

    padding-left:12px;

}

</style>

<div class="book-card">

    <div class="book-header">

        <h2>Tambah Buku Baru</h2>

        <p>
            Lengkapi seluruh informasi buku yang akan ditambahkan ke perpustakaan.
        </p>

    </div>

    <div class="book-body">

        <div class="section-title">

            Informasi Buku

        </div>

        <form action="{{ url('/buku/store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-6 mb-4">

                    <label class="form-label">

                        Judul Buku

                    </label>

                    <input
                        type="text"
                        name="judul"
                        value="{{ old('judul') }}"
                        class="form-control @error('judul') is-invalid @enderror"
                        placeholder="Masukkan judul buku">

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
                        value="{{ old('pengarang') }}"
                        class="form-control @error('pengarang') is-invalid @enderror"
                        placeholder="Nama pengarang">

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
                        value="{{ old('tahun_terbit') }}"
                        class="form-control @error('tahun_terbit') is-invalid @enderror"
                        placeholder="2026">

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
                        value="{{ old('stok',1) }}"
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
                    class="form-control @error('sinopsis') is-invalid @enderror"
                    placeholder="Tuliskan sinopsis buku...">{{ old('sinopsis') }}</textarea>

                @error('sinopsis')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                @enderror

            </div>

            <div class="mb-5">

                <label class="form-label">

                    Upload Sampul Buku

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

            <button class="btn btn-save">

                Simpan Buku

            </button>

            <a href="{{ url('/buku') }}" class="btn btn-outline-dark btn-back">

                ← Kembali

            </a>

        </form>

    </div>

</div>

@endsection