<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Buku;
use App\Models\Anggota;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['anggota', 'buku'])->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $anggotas = Anggota::all();
        $bukus = Buku::all();
        return view('admin.transaksi.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggota,id_anggota',
            'kode_buku' => 'required|exists:buku,kode_buku',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
        ]);

        // Generate transaction ID
        $id_transaksi = 'TRX' . time() . rand(100, 999);
        
        $data = $request->all();
        $data['id_transaksi'] = $id_transaksi;
        $data['status'] = 'borrowed';
        
        Transaksi::create($data);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaction created successfully.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with(['anggota', 'buku'])->findOrFail($id);
        $anggotas = Anggota::all();
        $bukus = Buku::all();
        return view('admin.transaksi.edit', compact('transaksi', 'anggotas', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggota,id_anggota',
            'kode_buku' => 'required|exists:buku,kode_buku',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:borrowed,returned'
        ]);

        $transaksi = Transaksi::where('id_transaksi', $id)->firstOrFail();
        $transaksi->update($request->all());

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::where('id_transaksi', $id)->firstOrFail();
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaction deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:borrowed,returned'
        ]);

        $transaksi = Transaksi::where('id_transaksi', $id)->firstOrFail();
        $transaksi->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Transaction status updated successfully.');
    }
}