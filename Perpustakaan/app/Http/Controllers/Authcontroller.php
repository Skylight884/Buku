<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Anggota;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
            'role' => ['required']
        ]);

        // First try to find user by username
        $user = User::where('username', $credentials['username'])->first();
        
        // If not found, try by email
        if (!$user) {
            $user = User::where('email', $credentials['username'])->first();
        }

        // Check if user exists and password matches
        if ($user && Hash::check($credentials['password'], $user->password)) {
            // Check if user has the correct role
            if ($user->role == $credentials['role']) {
                Auth::login($user);
                
                if ($user->role == 'admin') {
                    return redirect('/admin/dashboard');
                } else {
                    // Check if student has completed registration in anggota table
                    $anggota = Anggota::where('nis', $user->nis)->first();
                    
                    if (!$anggota) {
                        return redirect('/anggota/register')->with('error', 'Please complete your student registration first.');
                    }
                    
                    return redirect('/siswa/dashboard');
                }
            } else {
                return back()->withErrors([
                    'role' => 'Invalid role selected for this user.'
                ])->withInput();
            }
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function storeRegistration(Request $request)
    {  
        $request->validate([
            'nis' => ['required', 'unique:users,nis'],
            'name' => ['required'],
            'kelas' => ['required'],
            'jurusan' => ['required'],
            'username' => ['required', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'role' => ['required']
        ]);

      
        
        // Ensure NIS is stored as integer in both tables
        $nis = (int) $request->nis;
        
        $user = User::create([
            'nis' => $nis,
            'name' => $request->name,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        if ($user->role == 'student') {
            Anggota::create([
                'nis' => $nis,
                'nama' => $user->name,
                'kelas' => $user->kelas,
                'jurusan' => $user->jurusan,
            ]);
        }
        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }
}