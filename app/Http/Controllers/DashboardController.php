<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $totalUser = User::count();

        $dipinjam = Peminjaman::where('status', 'Sedang Dipinjam')->count();

        $dikembalikan = Peminjaman::where('status', 'Sudah Dikembalikan')->count();

        $totalDenda = Peminjaman::sum('biaya');

        $terbaru = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBuku',
            'totalUser',
            'dipinjam',
            'dikembalikan',
            'totalDenda',
            'terbaru'
        ));
    }
}