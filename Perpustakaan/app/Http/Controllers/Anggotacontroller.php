<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\Transaksi;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get anggota ID using NIS
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        if ($anggotaId) {
            $totalLoans = Transaksi::where('id_anggota', $anggotaId)->count();
            $activeLoans = Transaksi::where('id_anggota', $anggotaId)->where('status', 'borrowed')->count();
            $returnedLoans = Transaksi::where('id_anggota', $anggotaId)->where('status', 'returned')->count();
        } else {
            $totalLoans = 0;
            $activeLoans = 0;
            $returnedLoans = 0;
        }
        
        return view('siswa.dashboard', compact('totalLoans', 'activeLoans', 'returnedLoans'));
    }

    public function peminjaman()
    {
        $user = auth()->user();
        
        // Get anggota ID using NIS
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        $availableBooks = Buku::all();
        
        if ($anggotaId) {
            $myTransactions = Transaksi::where('id_anggota', $anggotaId)->where('status', 'borrowed')->get();
        } else {
            $myTransactions = collect();
        }
        
        return view('siswa.peminjaman', compact('availableBooks', 'myTransactions'));
    }

    public function pengembalian()
    {
        $user = auth()->user();
        
        // Get anggota ID using NIS
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        if ($anggotaId) {
            $borrowedBooks = Transaksi::where('id_anggota', $anggotaId)
                                     ->where('status', 'borrowed')
                                     ->with('buku')
                                     ->get();
        } else {
            $borrowedBooks = collect();
        }
        
        return view('siswa.pengembalian', compact('borrowedBooks'));
    }

    public function storePeminjaman(Request $request)
    {
        $user = auth()->user();
        
        // Get anggota ID using NIS
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        if (!$anggotaId) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
        
        $request->validate([
            'buku_id' => 'required|exists:buku,kode_buku',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
        ]);
        
        // Generate transaction ID
        $id_transaksi = 'TRX' . time() . rand(100, 999);
        
        $transaksi = Transaksi::create([
            'id_transaksi' => $id_transaksi,
            'id_anggota' => $anggotaId,
            'kode_buku' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'borrowed'
        ]);
        
        return redirect()->back()->with('success', 'Book borrowed successfully.');
    }

    public function updatePengembalian($id)
    {
       
        
        $transaksi = Transaksi::findOrFail($id);
        
        // Verify that this transaction belongs to the logged-in student
        $user = auth()->user();
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        if ($transaksi->id_anggota != $anggotaId) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $transaksi->update([
            'status' => 'returned'
        ]);
        
        return redirect()->route('siswa.history')->with('success', 'Book returned successfully.');
    }

    public function profile()
    {
        $user = auth()->user();
        return view('siswa.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        // Log that we've reached this method
        \Log::info('updateProfile called', [
            'user_id' => $user->id,
            'username' => $request->username,
        ]);
        
        $request->validate([
            'username' => ['required', 'unique:users,username,' . $user->id],
            'kelas' => ['required'],
            'jurusan' => ['required'],
        ]);
        
        // Update editable fields
        $user->update([
            'username' => $request->username,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
        ]);
        
        // Also update the corresponding anggota record
        $anggota = Anggota::where('nis', $user->nis)->first();
        if ($anggota) {
            $anggota->update([
                'kelas' => $request->kelas,
                'jurusan' => $request->jurusan,
            ]);
        }
        
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function history()
    {
        $user = auth()->user();
        
        // Force refresh user data from database
        $user->refresh();
        
        // Get anggota ID using NIS
        $anggotaId = Anggota::where('nis', $user->nis)->value('id_anggota');
        
        if ($anggotaId) {
            // Get fresh transaction data
            $transactions = Transaksi::where('id_anggota', $anggotaId)
                                ->with('buku')
                                ->orderBy('created_at', 'desc')
                                ->get();
                                
            $totalBorrowed = Transaksi::where('id_anggota', $anggotaId)->count();
            $returnedBooks = Transaksi::where('id_anggota', $anggotaId)->where('status', 'returned')->count();
            
            // Calculate late returns with fresh data
            $lateReturns = 0;
            foreach ($transactions as $transaction) {
                if ($transaction->tanggal_pengembalian) {
                    $dueDate = new \Carbon\Carbon($transaction->tanggal_kembali);
                    $returnDate = new \Carbon\Carbon($transaction->tanggal_pengembalian);
                    if ($returnDate->gt($dueDate)) {
                        $lateReturns++;
                    }
                }
            }
        } else {
            $transactions = collect();
            $totalBorrowed = 0;
            $returnedBooks = 0;
            $lateReturns = 0;
        }
        
        return view('siswa.history', compact('transactions', 'totalBorrowed', 'returnedBooks', 'lateReturns'));
    }

    public function index()
    {
        $anggotas = Anggota::with('user')->get();
        return view('admin.anggota', compact('anggotas'));
    }
}
