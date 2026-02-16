@extends('layouts.app')

@section('title', 'Edit Book')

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
                <a href="{{ route('admin.buku.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium">
                    <i class="fas fa-book"></i>
                    Books
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-exchange-alt"></i>
                    Transactions
                </a>
                <a href="{{ route('admin.anggota') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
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
                    <h1 class="text-2xl font-bold text-gray-800">Edit Book</h1>
                    <p class="text-gray-600">Update book details in the library</p>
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
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-book text-blue-600"></i>
                        Book Details
                    </h2>
                    
                    <form action="{{ route('admin.buku.update', $buku) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label for="kode_buku" class="block text-sm font-medium text-gray-700 mb-2">Book Code</label>
                            <input type="text" 
                                   id="kode_buku" 
                                   name="kode_buku" 
                                   value="{{ old('kode_buku', $buku->kode_buku) }}" 
                                   disabled
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                            <p class="mt-1 text-sm text-gray-500">Book code cannot be changed</p>
                        </div>
                        
                        <div>
                            <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                            <input type="text" 
                                   id="judul" 
                                   name="judul" 
                                   value="{{ old('judul', $buku->judul_buku) }}" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                            <p class="mt-1 text-sm text-gray-500">Full title of the book</p>
                        </div>
                        
                        <div>
                            <label for="penulis" class="block text-sm font-medium text-gray-700 mb-2">Author</label>
                            <input type="text" 
                                   id="penulis" 
                                   name="penulis" 
                                   value="{{ old('penulis', $buku->pengarang) }}" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                            <p class="mt-1 text-sm text-gray-500">Name of the book's author</p>
                        </div>
                        
                        <div>
                            <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-2">Publisher</label>
                            <input type="text" 
                                   id="penerbit" 
                                   name="penerbit" 
                                   value="{{ old('penerbit', $buku->penerbit) }}" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                            <p class="mt-1 text-sm text-gray-500">Publishing company name</p>
                        </div>
                        
                        <div>
                            <label for="tahun_terbit" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                            <input type="number" 
                                   id="tahun_terbit" 
                                   name="tahun_terbit" 
                                   value="{{ old('tahun_terbit', $buku->tahun) }}" 
                                   min="1900" 
                                   max="2026" 
                                   required
                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                            <p class="mt-1 text-sm text-gray-500">Publication year of the book</p>
                        </div>
                        
                        <div class="flex gap-4 pt-4 border-t border-gray-200">
                            <button type="submit" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Book
                            </button>
                            <a href="{{ route('admin.buku.index') }}" 
                               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                Back to List
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection