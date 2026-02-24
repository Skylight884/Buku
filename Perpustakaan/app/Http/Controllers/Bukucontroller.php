<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('admin.buku.index', compact('buku'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required|unique:buku',
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:2026'
        ]);

        Buku::create([
        'kode_buku'  => $request->kode_buku,
        'judul_buku' => $request->judul,
        'pengarang'  => $request->penulis,
        'penerbit'   => $request->penerbit,
        'tahun'      => $request->tahun_terbit,
    ]);

        return redirect()->route('admin.buku.index')->with('success', 'Book created successfully.');
    }

    public function edit($kode_buku)
    {
        $buku = Buku::findOrFail($kode_buku);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $kode_buku)
    {
        $request->validate([    
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:2026'
        ]);

        $buku = Buku::findOrFail($kode_buku);
        $buku->update([
        'judul_buku'  => $request->judul,
        'pengarang'   => $request->penulis,
        'penerbit'    => $request->penerbit,
        'tahun'       => $request->tahun_terbit,
        ]);
        return redirect()->route('admin.buku.index')->with('success', 'Book updated successfully.');
    }

        public function destroy($kode_buku)
        {
            $buku = Buku::findOrFail($kode_buku);
            $buku->delete();

            return redirect()->route('admin.buku.index')->with('success', 'Book deleted successfully.');
        }
}