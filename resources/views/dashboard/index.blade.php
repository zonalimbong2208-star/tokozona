@extends('layout.app')

@section('title','Dashboard')

@section('content')

<style>

body{
    background:#f3f4f6;
}

.dashboard-header{

    background:#111;

    color:white;

    border-radius:25px;

    padding:40px;

    margin-bottom:35px;

    box-shadow:0 15px 35px rgba(0,0,0,.10);

}

.dashboard-header h2{

    font-weight:700;

    margin-bottom:8px;

}

.dashboard-header p{

    margin:0;

    color:#d1d5db;

}

.stat-card{

    background:white;

    border:none;

    border-radius:20px;

    padding:28px;

    text-align:center;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

    transition:.3s;

    height:100%;

}

.stat-card:hover{

    transform:translateY(-6px);

}

.stat-icon{

    width:70px;

    height:70px;

    margin:auto;

    border-radius:50%;

    background:#111;

    color:white;

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:30px;

    margin-bottom:18px;

}

.stat-number{

    font-size:36px;

    font-weight:700;

    color:#111;

}

.stat-title{

    color:#666;

    font-size:15px;

}

.table-card{

    margin-top:40px;

    background:white;

    border:none;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.table-header{

    background:#111;

    color:white;

    padding:20px 30px;

    font-size:20px;

    font-weight:600;

}

.table thead{

    background:#111;

    color:white;

}

.table td,
.table th{

    vertical-align:middle;

}

.badge{

    padding:8px 14px;

    font-size:13px;

}

.total-card{

    margin-top:25px;

    background:#111;

    color:white;

    border-radius:20px;

    padding:35px;

    text-align:center;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.total-card h5{

    color:#d1d5db;

}

.total-card h2{

    margin-top:10px;

    font-size:38px;

    font-weight:700;

}

</style>

<div class="dashboard-header">

    <h2>

        👋 Selamat Datang, Zona Josh Ruiz Ganteng

    </h2>

    <p>

        Semoga harimu menyenangkan. Berikut ringkasan aktivitas perpustakaan hari ini.

    </p>

</div>

<div class="row g-4">

    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                📚

            </div>

            <div class="stat-number">

                {{ $totalBuku }}

            </div>

            <div class="stat-title">

                Total Buku

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                👥

            </div>

            <div class="stat-number">

                {{ $totalUser }}

            </div>

            <div class="stat-title">

                Total User

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                📖

            </div>

            <div class="stat-number">

                {{ $dipinjam }}

            </div>

            <div class="stat-title">

                Sedang Dipinjam

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6">

        <div class="stat-card">

            <div class="stat-icon">

                ✅

            </div>

            <div class="stat-number">

                {{ $dikembalikan }}

            </div>

            <div class="stat-title">

                Dikembalikan

            </div>

        </div>

    </div>

</div>

<div class="total-card">

    <h5>

        Total Denda

    </h5>

    <h2>

        Rp {{ number_format($totalDenda,0,',','.') }}

    </h2>

</div>

<div class="table-card">

    <div class="table-header">

        5 Data Peminjaman Terbaru

    </div>

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Peminjam</th>

                    <th>Buku</th>

                    <th>Durasi</th>

                    <th>Biaya</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($terbaru as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->user->name }}</td>

                    <td>{{ $item->buku->judul }}</td>

                    <td>{{ $item->durasi }} Hari</td>

                    <td>

                        Rp {{ number_format($item->biaya,0,',','.') }}

                    </td>

                    <td>

                        @if($item->status=="Menunggu Konfirmasi")

                            <span class="badge bg-secondary">

                                {{ $item->status }}

                            </span>

                        @elseif($item->status=="Sedang Dipinjam")

                            <span class="badge bg-dark">

                                {{ $item->status }}

                            </span>

                        @else

                            <span class="badge bg-success">

                                {{ $item->status }}

                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center py-4">

                        Belum ada data peminjaman.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection