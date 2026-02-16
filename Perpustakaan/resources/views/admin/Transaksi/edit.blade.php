@extends('layouts.app')

@section('title', 'Edit Transaction')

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
                <a href="{{ route('admin.transaksi.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium">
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
                    <h1 class="text-2xl font-bold text-gray-800">Edit Transaction</h1>
                    <p class="text-gray-600">Create a new borrowing or returning transaction</p>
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
            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-4 mb-8 pb-6 border-b border-gray-200">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-invoice text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Edit Transaction #{{ $transaksi->id_transaksi }}</h2>
                            <p class="text-gray-600">Update the transaction details below</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.transaksi.update', $transaksi->id_transaksi) }}" method="POST" class="space-y-8">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                        <i class="fas fa-user text-blue-600"></i>
                                        Transaction Info
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label for="transaction_type" class="block text-sm font-medium text-gray-700 mb-2">Transaction Type *</label>
                                            <select id="transaction_type" name="transaction_type" required
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                                <option value="">Select Type</option>
                                                <option value="borrow" {{ old('transaction_type', $transaksi->status == 'borrowed' ? 'borrow' : 'return') == 'borrow' ? 'selected' : '' }}>Borrow</option>
                                                <option value="return" {{ old('transaction_type', $transaksi->status == 'returned' ? 'return' : 'borrow') == 'return' ? 'selected' : '' }}>Return</option>
                                            </select>
                                            @error('transaction_type')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                            <select id="status" name="status" required
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                                <option value="">Select Status</option>
                                                <option value="borrowed" {{ old('status', $transaksi->status) == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                                                <option value="returned" {{ old('status', $transaksi->status) == 'returned' ? 'selected' : '' }}>Returned</option>
                                            </select>
                                            @error('status')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="id_anggota" class="block text-sm font-medium text-gray-700 mb-2">Member *</label>
                                            <select id="id_anggota" name="id_anggota" required
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                                <option value="">Select Member</option>
                                                @foreach($anggotas as $anggota)
                                                    <option value="{{ $anggota->id_anggota }}" {{ old('id_anggota', $transaksi->id_anggota) == $anggota->id_anggota ? 'selected' : '' }}>{{ $anggota->nama }} ({{ $anggota->nis }})</option>
                                                @endforeach
                                            </select>
                                            @error('id_anggota')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200" id="dates-section">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                        <i class="fas fa-calendar text-green-600"></i>
                                        Dates
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        <div id="borrow-date-section">
                                            <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-2">Borrow Date *</label>
                                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam) }}" required
                                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                            @error('tanggal_pinjam')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div id="return-date-section">
                                            <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700 mb-2">Return Date *</label>
                                            <input type="date" id="tanggal_kembali" name="tanggal_kembali" value="{{ old('tanggal_kembali', $transaksi->tanggal_kembali) }}" required
                                                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                            @error('tanggal_kembali')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                        <i class="fas fa-book text-purple-600"></i>
                                        Book Selection
                                    </h3>
                                    
                                    <div class="space-y-4">
                                        <div>
                                            <label for="kode_buku" class="block text-sm font-medium text-gray-700 mb-2">Book *</label>
                                            <select id="kode_buku" name="kode_buku" required
                                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                                                <option value="">Select Book</option>
                                                @foreach($bukus as $buku)
                                                    <option value="{{ $buku->kode_buku }}" {{ old('kode_buku', $transaksi->kode_buku) == $buku->kode_buku ? 'selected' : '' }}>{{ $buku->judul_buku }}</option>
                                                @endforeach
                                            </select>
                                            @error('kode_buku')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                        <i class="fas fa-comment text-yellow-600"></i>
                                        Description
                                    </h3>
                                    
                                    <div>
                                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                                        <textarea id="keterangan" name="keterangan" rows="5"
                                                  class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                                                  placeholder="Enter transaction notes...">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                                        @error('keterangan')
                                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-4 justify-end pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.transaksi.index') }}" 
                               class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition-all duration-200 flex items-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-all duration-200 flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Transaction
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const transactionTypeSelect = document.getElementById('transaction_type');
            const borrowDateSection = document.getElementById('borrow-date-section');
            const returnDateSection = document.getElementById('return-date-section');
            const borrowDateInput = document.getElementById('tanggal_pinjam');
            const returnDateInput = document.getElementById('tanggal_kembali');
            
            transactionTypeSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                
                if (selectedValue === 'borrow') {
                    // For borrow transaction
                    borrowDateSection.style.display = 'block';
                    returnDateSection.style.display = 'block';
                    
                    // Make both fields required
                    borrowDateInput.required = true;
                    returnDateInput.required = true;
                    
                    // Change labels
                    borrowDateSection.querySelector('label').textContent = 'Borrow Date *';
                    returnDateSection.querySelector('label').textContent = 'Expected Return Date *';
                } else if (selectedValue === 'return') {
                    // For return transaction
                    borrowDateSection.style.display = 'block';
                    returnDateSection.style.display = 'block';
                    
                    // Make both fields required
                    borrowDateInput.required = true;
                    returnDateInput.required = true;
                    
                    // Change labels
                    borrowDateSection.querySelector('label').textContent = 'Actual Borrow Date *';
                    returnDateSection.querySelector('label').textContent = 'Return Date *';
                } else {
                    // If no selection, show both sections
                    borrowDateSection.style.display = 'block';
                    returnDateSection.style.display = 'block';
                }
            });
            
            // Initialize on page load
            // Set the initial value based on the transaction status
            const transactionStatus = "{{ $transaksi->status }}";
            if (transactionStatus === 'borrowed') {
                transactionTypeSelect.value = 'borrow';
            } else if (transactionStatus === 'returned') {
                transactionTypeSelect.value = 'return';
            }
            transactionTypeSelect.dispatchEvent(new Event('change'));
        });
        </script>
        @endpush
    </div>
</div>
@endsection