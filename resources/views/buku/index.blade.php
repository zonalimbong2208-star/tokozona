@extends('layout.app')

@section('title','Katalog Buku')

@section('content')

<style>

body{
    background:#f3f4f6;
}

.dashboard-card{

    background:white;

    border-radius:24px;

    overflow:hidden;

    box-shadow:0 15px 35px rgba(0,0,0,.08);

}

.header-box{

    background:#111;

    color:white;

    padding:40px;

}

.header-box h2{

    font-size:34px;

    font-weight:700;

    margin-bottom:8px;

}

.header-box p{

    color:#d6d6d6;

    margin:0;

}

.info-card{

    background:#111;

    color:white;

    border-radius:18px;

    padding:20px;

    text-align:center;

}

.info-card h3{

    font-size:34px;

    font-weight:700;

    margin:0;

}

.info-card small{

    color:#d1d5db;

}

.search-box{

    background:#fff;

    border-radius:18px;

    padding:25px;

    box-shadow:0 8px 20px rgba(0,0,0,.06);

}

.form-control{

    height:50px;

    border-radius:12px;

    border:2px solid #ddd;

}

.form-control:focus{

    box-shadow:none;

    border-color:#000;

}

.btn-search{

    background:#111;

    color:white;

    border-radius:12px;

    padding:12px 28px;

}

.btn-search:hover{

    background:#333;

    color:white;

}

.btn-add{

    background:#111;

    color:white;

    border-radius:12px;

    padding:12px 20px;

}

.btn-add:hover{

    background:#333;

    color:white;

}

.btn-pdf{

    border-radius:12px;

    padding:12px 20px;

}

.table-box{

    margin-top:30px;

    background:white;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.table thead{

    background:#111;

    color:white;

}

.table td,
.table th{

    vertical-align:middle;

}

.cover{

    width:70px;

    height:100px;

    object-fit:cover;

    border-radius:10px;

    border:1px solid #ddd;

}

.book-title{

    font-weight:700;

    color:#111;

}

.stock{

    font-weight:600;

}

</style>

<div class="dashboard-card">

    <div class="header-box">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h2> Katalog Buku</h2>

                <p>

                    Kelola seluruh koleksi buku perpustakaan dalam satu halaman.

                </p>

            </div>

            <div class="col-md-4 text-md-end mt-3 mt-md-0">

                @can('isPustakawan')

                <a href="{{ url('/buku/create') }}"
                   class="btn btn-add">

                    <i class="bi bi-plus-circle"></i>

                    Tambah Buku

                </a>

                <a href="{{ route('buku.pdf') }}"
                   class="btn btn-outline-light btn-pdf">

                    <i class="bi bi-file-earmark-pdf"></i>

                    PDF

                </a>

                @endcan

            </div>

        </div>

    </div>

    <div class="p-4">

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        <div class="row mb-4">

            <div class="col-md-3">

                <div class="info-card">

                    <h3>

                        {{ $data->count() }}

                    </h3>

                    <small>Total Buku</small>

                </div>

            </div>

            <div class="col-md-9">

                <div class="search-box">

                    <form action="{{ url('/buku') }}"
                          method="GET">

                        <div class="row">

                            <div class="col-md-10">

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    value="{{ request('search') }}"
                                    placeholder="Cari berdasarkan judul atau pengarang...">

                            </div>

                            <div class="col-md-2">

                                <button class="btn btn-search w-100">

                                    <i class="bi bi-search"></i>

                                    Cari

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <div class="table-box">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr class="text-center">

                            <th>No</th>

                            <th>Sampul</th>

                            <th>Judul</th>

                            <th>Pengarang</th>

                            <th>Tahun</th>

                            <th>Stok</th>

                            <th>Sinopsis</th>

                            <th width="180">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody>
                        @forelse($data as $item)

<tr>

    <td class="text-center">

        {{ $loop->iteration }}

    </td>

    <td class="text-center">

        @if($item->sampul_buku)

        <img
            src="{{ asset('storage/'.$item->sampul_buku) }}"
            class="cover">

        @else

        <div class="d-flex justify-content-center">

            <div style="
                width:70px;
                height:100px;
                background:#ececec;
                border-radius:10px;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#888;
                font-size:12px;">

                No Cover

            </div>

        </div>

        @endif

    </td>

    <td>

        <div class="book-title">

            {{ $item->judul }}

        </div>

    </td>

    <td>

        {{ $item->pengarang }}

    </td>

    <td class="text-center">

        {{ $item->tahun_terbit }}

    </td>

    <td class="text-center">

        @if($item->stok > 0)

        <span class="badge bg-dark stock">

            {{ $item->stok }}

        </span>

        @else

        <span class="badge bg-secondary">

            Habis

        </span>

        @endif

    </td>

    <td style="max-width:280px;">

        {{ \Illuminate\Support\Str::limit($item->sinopsis,120) }}

    </td>

    <td class="text-center">

        @can('isPustakawan')

        <a href="{{ url('/buku/'.$item->id.'/edit') }}"
            class="btn btn-outline-dark btn-sm mb-1">

            <i class="bi bi-pencil-square"></i>

            Edit

        </a>

        <form
            action="{{ url('/buku/'.$item->id) }}"
            method="POST"
            class="d-inline">

            @csrf
            @method('DELETE')

            <button
                class="btn btn-danger btn-sm mb-1"
                onclick="return confirm('Yakin ingin menghapus buku ini?')">

                <i class="bi bi-trash"></i>

                Hapus

            </button>

        </form>

        @endcan

        @cannot('isPustakawan')

        @if($item->stok > 0)

        <a href="{{ route('peminjaman.create',['buku_id'=>$item->id]) }}"
            class="btn btn-dark btn-sm">

            <i class="bi bi-book"></i>

            Pinjam

        </a>

        @else

        <button
            class="btn btn-secondary btn-sm"
            disabled>

            Stok Habis

        </button>

        @endif

        @endcannot

    </td>

</tr>

@empty

<tr>

    <td colspan="8"
        class="text-center py-5">

        <i class="bi bi-book fs-1 d-block mb-3"></i>

        <h5>

            Belum ada data buku

        </h5>

        <p class="text-muted mb-0">

            Silakan tambahkan buku terlebih dahulu.

        </p>

    </td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

</div>

@endsection