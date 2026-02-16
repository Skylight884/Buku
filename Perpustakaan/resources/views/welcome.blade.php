@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-800 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden">
        <!-- Top Header Section with Blue Gradient -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 rounded-t-2xl p-12 text-center">
            <h1 class="text-white text-4xl md:text-5xl font-bold mb-3">Perpustakaan Digital</h1>
            <p class="text-blue-100 text-lg md:text-xl opacity-80">Sistem Manajemen Transaksi</p>
        </div>
        
        <!-- Main Content Section -->
        <div class="p-12">
            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 text-center mb-6">Selamat Datang di Perpustakaan Digital</h2>
            
            <p class="text-gray-600 text-center mb-10 max-w-2xl mx-auto leading-relaxed">
                Sistem manajemen perpustakaan digital yang modern dan efisien untuk mengelola buku, peminjaman, 
                serta riwayat transaksi dengan mudah dan cepat. Platform ini dirancang khusus untuk 
                memudahkan proses administrasi perpustakaan sekolah.
            </p>
            
            <div class="flex justify-center">
                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-8 rounded-full text-lg transition duration-300">
                    Mulai Baca!
                </a>
            </div>
        </div>
    </div>
</div>
@endsection