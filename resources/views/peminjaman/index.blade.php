@extends('layout.app')

@section('title','Data Peminjaman')

@section('content')

<style>

body{
    background:#f3f4f6;
}

.borrow-box{

    background:#fff;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 15px 35px rgba(0,0,0,.08);

}

.borrow-header{

    background:#111;

    color:#fff;

    padding:35px 40px;

}

.borrow-header h2{

    font-weight:700;

    margin-bottom:8px;

}

.borrow-header p{

    color:#d1d5db;

    margin-bottom:0;

}

.info-card{

    background:#111;

    color:white;

    border-radius:15px;

    padding:20px;

    text-align:center;

    margin-bottom:25px;

}

.info-card h3{

    font-size:32px;

    font-weight:700;

    margin-bottom:0;

}

.info-card small{

    color:#d1d5db;

}

.table{

    margin-bottom:0;

}

.table thead{

    background:#111;

    color:white;

}

.table td,
.table th{

    vertical-align:middle;

}

.table tbody tr:hover{

    background:#f8f9fa;

}

.badge{

    padding:8px 15px;

    font-size:13px;

}

.btn-add{

    background:#111;

    color:white;

    border-radius:12px;

    padding:10px 22px;

    font-weight:600;

}

.btn-add:hover{

    background:#333;

    color:white;

}

.empty-box{

    padding:50px;

    text-align:center;

    color:#777;

}

.empty-box h5{

    margin-top:15px;

}

</style>

<div class="borrow-box">

    <div class="borrow-header d-flex justify-content-between align-items-center flex-wrap">

        <div>

            <h2>

                📚 Data Peminjaman Buku

            </h2>

            <p>

                Daftar seluruh transaksi peminjaman buku perpustakaan.

            </p>

        </div>

        @can('isAnggota')

        <a
            href="{{ url('/peminjaman/create') }}"
            class="btn btn-add">

            + Pinjam Buku

        </a>

        @endcan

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

                    <small>Total Peminjaman</small>

                    <h3>

                        {{ $data->count() }}

                    </h3>

                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama Anggota</th>

                        <th>Judul Buku</th>

                        <th>Durasi</th>

                        <th>Biaya</th>

                        <th>Status</th>

                        @can('isPustakawan')

                        <th width="180">

                            Aksi

                        </th>

                        @endcan

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $item->user->name }}

                        </td>

                        <td>

                            <strong>

                                {{ $item->buku->judul }}

                            </strong>

                        </td>

                        <td>

                            {{ $item->durasi }} Hari

                        </td>

                        <td>

                            Rp {{ number_format($item->biaya,0,',','.') }}

                        </td>

                        <td>

                            @if($item->status=='Menunggu Konfirmasi')

                            <span class="badge bg-secondary">

                                Menunggu Konfirmasi

                            </span>

                            @elseif($item->status=='Sedang Dipinjam')

                            <span class="badge bg-dark">

                                Sedang Dipinjam

                            </span>

                            @else

                            <span class="badge bg-success">

                                Sudah Dikembalikan

                            </span>

                            @endif

                        </td>

                        @can('isPustakawan')

                        <td>

                            <a
                                href="{{ url('/peminjaman/'.$item->id.'/edit') }}"
                                class="btn btn-outline-dark btn-sm">

                                ✏️ Edit

                            </a>

                            <form
                                action="{{ url('/peminjaman/'.$item->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                @csrf

                                @method('DELETE')

                                <button
                                    class="btn btn-danger btn-sm">

                                    🗑 Hapus

                                </button>

                            </form>

                        </td>

                        @endcan

                    </tr>

                    @empty

                    <tr>

                        @can('isPustakawan')

                        <td colspan="7">

                        @else

                        <td colspan="6">

                        @endcan

                            <div class="empty-box">

                                <div style="font-size:60px;">

                                    📖

                                </div>

                                <h5>

                                    Belum Ada Data Peminjaman

                                </h5>

                                <p>

                                    Data peminjaman akan muncul di sini.

                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection