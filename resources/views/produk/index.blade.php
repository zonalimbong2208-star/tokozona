@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')



<!-- Header Halaman dan Tombol Tambah -->
<div class="d-flex justify-content-between align-items-center mb-4 mt-2">

    <h1 class="h3 mb-0">
        Daftar Produk Tersedia
    </h1>

    @can('isPustakawan')
    <a href="/produk/create" class="btn btn-primary">
        + Tambah Produk
    </a>
    @endcan

</div>

<div class="row">

    @foreach($data_produk as $item)

    <div class="col-md-4 mb-4">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <h5 class="card-title fw-bold">
                    {{ $item->nama_produk }}
                </h5>

                <h6 class="card-subtitle mb-3 text-primary">
                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                </h6>

                <p class="card-text text-muted">
                    {{ \Illuminate\Support\Str::limit($item->deskripsi, 50) }}
                </p>

                @if($item->stok > 0)

                <p class="card-text text-success fw-semibold">
                    Stok: {{ $item->stok }} Tersedia
                </p>

                <a href="#" class="btn btn-primary w-100">
                    Beli Sekarang
                </a>

                @else

                <p class="card-text text-danger fw-semibold">
                    Stok Habis
                </p>

                @endif

                @can('isPustakawan')

                <div class="mt-4 pt-3 border-top d-flex">

                    <a href="/produk/{{ $item->id }}/edit"
                        class="btn btn-warning btn-sm w-50 me-2">
                        Edit
                    </a>

                    <form
                        action="/produk/{{ $item->id }}"
                        method="POST"
                        class="w-50">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm w-100"
                            onclick="return confirm('Yakin hapus produk?')">
                            Hapus
                        </button>

                    </form>

                </div>

                @endcan

            </div>

        </div>

    </div>

    @endforeach

</div>

@endsection