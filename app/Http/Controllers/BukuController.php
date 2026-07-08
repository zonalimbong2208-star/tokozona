<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar buku + pencarian
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $data = Buku::when($search, function ($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhere('pengarang', 'like', "%{$search}%");
            })
            ->orderBy('judul', 'asc')
            ->get();

        return view('buku.index', compact('data', 'search'));
    }

    /**
     * Export PDF
     */
    public function pdf()
    {
        $data = Buku::orderBy('judul')->get();

        $pdf = Pdf::loadView('buku.pdf', compact('data'));

        return $pdf->download('Daftar_Buku.pdf');
    }

    /**
     * Form tambah buku
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Simpan buku
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'         => 'required|min:5',
            'pengarang'     => 'required|regex:/^[A-Za-z\s]+$/',
            'tahun_terbit'  => 'required|integer|min:1900|max:2026',
            'stok'          => 'required|integer|min:0',
            'sinopsis'      => 'nullable',
            'sampul_buku'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'judul',
            'pengarang',
            'tahun_terbit',
            'stok',
            'sinopsis'
        ]);

        if ($request->hasFile('sampul_buku')) {

            $data['sampul_buku'] = $request
                ->file('sampul_buku')
                ->store('sampul_buku', 'public');
        }

        Buku::create($data);

        return redirect('/buku')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Form edit buku
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    /**
     * Update buku
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'         => 'required|min:5',
            'pengarang'     => 'required|regex:/^[A-Za-z\s]+$/',
            'tahun_terbit'  => 'required|integer|min:1900|max:2026',
            'stok'          => 'required|integer|min:0',
            'sinopsis'      => 'nullable',
            'sampul_buku'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buku = Buku::findOrFail($id);

        $data = $request->only([
            'judul',
            'pengarang',
            'tahun_terbit',
            'stok',
            'sinopsis'
        ]);

        if ($request->hasFile('sampul_buku')) {

            if (
                $buku->sampul_buku &&
                Storage::disk('public')->exists($buku->sampul_buku)
            ) {
                Storage::disk('public')->delete($buku->sampul_buku);
            }

            $data['sampul_buku'] = $request
                ->file('sampul_buku')
                ->store('sampul_buku', 'public');
        }

        $buku->update($data);

        return redirect('/buku')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Hapus buku
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        if (
            $buku->sampul_buku &&
            Storage::disk('public')->exists($buku->sampul_buku)
        ) {
            Storage::disk('public')->delete($buku->sampul_buku);
        }

        $buku->delete();

        return redirect('/buku')
            ->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * Modul lama
     */
    public function detail($id)
    {
        return "Anda sedang melihat detail buku dengan ID: " . $id;
    }

    public function kategori($genre)
    {
        return "Menampilkan daftar buku dengan kategori: " . $genre;
    }
}