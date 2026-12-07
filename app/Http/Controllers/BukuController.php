<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $buku = Buku::when($cari, function ($query) use ($cari) {
                $query->where('judul', 'like', '%' . $cari . '%')
                      ->orWhere('penulis', 'like', '%' . $cari . '%')
                      ->orWhere('penerbit', 'like', '%' . $cari . '%');
            })
            ->orderBy('judul')
            ->get();

        return view('buku.buku', compact('buku', 'cari'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'    => 'required|max:255',
            'penulis'  => 'required|max:255',
            'penerbit' => 'required|max:255',
            'isbn'     => 'required|max:20|unique:bukus,isbn',
            'tahun'    => 'required|digits:4|numeric',
            'stok'     => 'required|numeric|min:0',
        ]);

        Buku::create($validated);

        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul'    => 'required|max:255',
            'penulis'  => 'required|max:255',
            'penerbit' => 'required|max:255',
            'isbn'     => 'required|max:20|unique:bukus,isbn,' . $id,
            'tahun'    => 'required|digits:4|numeric',
            'stok'     => 'required|numeric|min:0',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validated);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus!');
    }
}
