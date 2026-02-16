@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="min-h-screen bg-gray-50 flex">
    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-lg min-h-screen border-r border-gray-200">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Library Admin</h2>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.buku.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-book"></i>
                    Books
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-exchange-alt"></i>
                    Transactions
                </a>
                <a href="{{ route('admin.anggota') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium">
                    <i class="fas fa-users"></i>
                    Members
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto">
        <!-- Top Navigation -->
        <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Member</h1>
                    <p class="text-gray-600">Update member information</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="p-6">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Member Summary Card -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-6">
                            <div class="text-center">
                                <div class="bg-gray-200 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-user text-gray-600 text-3xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-1">{{ $anggota->nama }}</h3>
                                <p class="text-gray-600 mb-4">Member Account</p>
                                
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">NIS:</span>
                                        <span class="font-medium">{{ $anggota->nis }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Class:</span>
                                        <span class="font-medium">{{ $anggota->kelas ?? 'Not set' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Major:</span>
                                        <span class="font-medium">{{ $anggota->jurusan ?? 'Not set' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Member Information</h2>
                            
                            <form action="{{ route('admin.anggota.update', $anggota->id_anggota) }}" method="POST" class="space-y-6">
                                @csrf
                                @method('PUT')
                                
                                <!-- Editable Fields -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                                        <input type="text" 
                                               id="nama" 
                                               name="nama" 
                                               value="{{ old('nama', $anggota->nama) }}" 
                                               required
                                               class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                        @error('nama')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                        <input type="email" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email', $anggota->user->email ?? '') }}" 
                                               required
                                               class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                        @error('email')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="nis" class="block text-sm font-medium text-gray-700 mb-2">NIS (Student ID) *</label>
                                        <input type="text" 
                                               id="nis" 
                                               name="nis" 
                                               value="{{ old('nis', $anggota->nis) }}" 
                                               required
                                               class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                        @error('nis')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">Class *</label>
                                        <input type="text" 
                                               id="kelas" 
                                               name="kelas" 
                                               value="{{ old('kelas', $anggota->kelas) }}" 
                                               required
                                               class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                                               placeholder="Enter class (e.g., X RPL 1)">
                                        @error('kelas')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div>
                                        <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">Major *</label>
                                        <input type="text" 
                                               id="jurusan" 
                                               name="jurusan" 
                                               value="{{ old('jurusan', $anggota->jurusan) }}" 
                                               required
                                               class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                                               placeholder="Enter major (e.g., Rekayasa Perangkat Lunak)">
                                        @error('jurusan')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                                    <button type="submit" 
                                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                        <i class="fas fa-save"></i>
                                        Update Member
                                    </button>
                                    
                                    <a href="{{ route('admin.anggota') }}" 
                                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                        <i class="fas fa-arrow-left"></i>
                                        Back to Members
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection