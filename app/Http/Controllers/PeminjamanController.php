<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Daftar peminjaman
     */
    public function index()
    {
        if (Auth::user()->role == 'anggota') {

            $data = Peminjaman::with(['user', 'buku'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        } else {

            $data = Peminjaman::with(['user', 'buku'])
                ->latest()
                ->get();
        }

        return view('peminjaman.index', compact('data'));
    }

    /**
     * Form tambah
     */
    public function create(Request $request)
    {
        $bukus = Buku::where('stok', '>', 0)->get();

        return view('peminjaman.create', compact('bukus'));
    }

    /**
     * Simpan
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($request) {

            $buku = Buku::findOrFail($request->buku_id);

            if ($buku->stok <= 0) {
                throw new \Exception('Stok buku habis.');
            }

            $biaya = 0;

            if ($request->durasi > 3) {
                $biaya = ($request->durasi - 3) * 2000;
            }

            Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $request->buku_id,
                'durasi' => $request->durasi,
                'biaya' => $biaya,
                'status' => 'Menunggu Konfirmasi'
            ]);

            $buku->decrement('stok');
        });

        return redirect('/peminjaman')
            ->with('success', 'Peminjaman berhasil dibuat.');
    }

    /**
     * Form edit (Hanya pustakawan)
     */
    public function edit($id)
    {
        if (Auth::user()->role == 'anggota') {
            abort(403);
        }

        $peminjaman = Peminjaman::findOrFail($id);

        $users = User::all();

        $bukus = Buku::all();

        return view('peminjaman.edit', compact(
            'peminjaman',
            'users',
            'bukus'
        ));
    }

    /**
     * Update (Hanya pustakawan)
     */
    public function update(Request $request, $id)
    {
        if (Auth::user()->role == 'anggota') {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'durasi' => 'required|integer|min:1',
            'status' => 'required|in:Menunggu Konfirmasi,Sedang Dipinjam,Sudah Dikembalikan'
        ]);

        DB::transaction(function () use ($request, $id) {

            $peminjaman = Peminjaman::findOrFail($id);

            $buku = Buku::findOrFail($request->buku_id);

            $biaya = 0;

            if ($request->durasi > 3) {
                $biaya = ($request->durasi - 3) * 2000;
            }

            if (
                $peminjaman->status != "Sudah Dikembalikan" &&
                $request->status == "Sudah Dikembalikan"
            ) {
                $buku->increment('stok');
            }

            $peminjaman->update([
                'user_id' => $request->user_id,
                'buku_id' => $request->buku_id,
                'durasi' => $request->durasi,
                'biaya' => $biaya,
                'status' => $request->status
            ]);
        });

        return redirect('/peminjaman')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Hapus (Hanya pustakawan)
     */
    public function destroy($id)
    {
        if (Auth::user()->role == 'anggota') {
            abort(403);
        }

        DB::transaction(function () use ($id) {

            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status != 'Sudah Dikembalikan') {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->delete();
        });

        return redirect('/peminjaman')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function show($id)
    {
        //
    }
}
