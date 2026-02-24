<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\Anggota;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBooks = Buku::count();
        $totalMembers = User::where('role', 'student')->count();
        $totalTransactions = Transaksi::count();
        
        return view('admin.dashboard', compact('totalBooks', 'totalMembers', 'totalTransactions'));
    }

    public function transaksi()
    {
        $transaksis = Transaksi::with(['user', 'buku'])->get();
        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function anggota()
    {
        $anggotas = Anggota::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'student');
            })
            ->get();
        return view('admin.Anggota.index', compact('anggotas'));
    }

    public function editAnggota($id)
    {
        $anggota = Anggota::with('user')->findOrFail($id);
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function updateAnggota(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'nis' => 'required|string|unique:anggota,nis,' . $id . ',id_anggota|unique:users,nis,' . $id . ',id'
        ]);

        $anggota = Anggota::findOrFail($id);
        
        // Update anggota table
        $anggota->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan
        ]);

        // Also update the corresponding user record
        if ($anggota->user) {
            $anggota->user->update([
                'name' => $request->nama,
                'email' => $request->email,
                'nis' => $request->nis,
                'kelas' => $request->kelas,
                'jurusan' => $request->jurusan
            ]);
        }

        return redirect()->route('admin.anggota')->with('success', 'Member updated successfully.');
    }

    public function destroyAnggota($id)
{
    $anggota = Anggota::findOrFail($id);
    
    // Check if user has any active transactions
    $hasTransactions = Transaksi::where('id_anggota', $anggota->id_anggota)->exists();
    
    if ($hasTransactions) {
        return redirect()->back()->with('error', 'Cannot delete member - they have transaction history in the system.');
    }
    
    // Also check if user account exists
    $user = User::where('nis', $anggota->nis)->first();
    if ($user) {
        $user->delete();
    }
    
    $anggota->delete();
    
    return redirect()->route('admin.anggota')->with('success', 'Member deleted successfully.');
}

public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->user->delete();
        $anggota->delete();
        return redirect()->route('admin.anggota')->with('success', 'Member deleted successfully.');
    }
    
}