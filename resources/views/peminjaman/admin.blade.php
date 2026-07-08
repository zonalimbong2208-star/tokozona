@extends('layouts.app')
@section('title', 'Manajemen Peminjaman')

@section('content')
<div class="container">
    <h2 class="mb-4">Manajemen Peminjaman</h2>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nama User</th>
                        <th>Buku</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Update</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $item)
                    <tr>
                        <td>#PMJ-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->buku->judul }}</td>
                        <td>{{ $item->durasi }} hari</td>
                        <td class="text-success fw-bold">
                            Rp {{ number_format($item->biaya, 0, ',', '.') }}
                        </td>

                        <!-- STATUS -->
                        <td>
                            @if($item->status == 'Menunggu Konfirmasi')
                            <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                            @elseif($item->status == 'Sedang Dipinjam')
                            <span class="badge bg-info">{{ $item->status }}</span>
                            @else
                            <span class="badge bg-success">{{ $item->status }}</span>
                            @endif
                        </td>

                        <!-- FORM UPDATE STATUS -->
                        <td style="width: 250px;">
                            <form action="/admin/peminjaman/{{ $item->id }}" method="POST" class="d-flex">
                                @csrf
                                @method('PUT')

                                <select name="status" class="form-select form-select-sm me-2">
                                    <option value="Menunggu Konfirmasi"
                                        {{ $item->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                        Menunggu Konfirmasi
                                    </option>

                                    <option value="Sedang Dipinjam"
                                        {{ $item->status == 'Sedang Dipinjam' ? 'selected' : '' }}>
                                        Sedang Dipinjam
                                    </option>

                                    <option value="Sudah Dikembalikan"
                                        {{ $item->status == 'Sudah Dikembalikan' ? 'selected' : '' }}>
                                        Sudah Dikembalikan
                                    </option>
                                </select>

                                <button type="submit" class="btn btn-sm btn-primary">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data peminjaman
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection