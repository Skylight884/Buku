@extends('layouts.app')

@section('title', 'Borrowing History')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 rounded-b-2xl shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Borrowing History</h1>
                    <p class="text-blue-100 text-lg">View your complete borrowing transaction history</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('siswa.dashboard') }}" class="text-white hover:text-blue-200 transition-colors duration-200 flex items-center gap-1">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Borrowed</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalBorrowed }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-book text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Returned Books</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $returnedBooks }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Late Returns</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $lateReturns }}</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-lg">
                        <i class="fas fa-clock text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" 
                               id="searchHistory" 
                               placeholder="Search by book title, author, or code" 
                               class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                    </div>
                </div>
                
                <!-- Status Filter -->
                <div>
                    <select id="statusFilter" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                        <option value="">All Status</option>
                        <option value="borrowed">Currently Borrowed</option>
                        <option value="returned">Returned</option>
                        <option value="overdue">Overdue</option>
                        <option value="late">Late Return</option>
                    </select>
                </div>
                
                <!-- Date Range Filter -->
                <div>
                    <select id="dateFilter" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                        <option value="">All Time</option>
                        <option value="last7">Last 7 Days</option>
                        <option value="last30">Last 30 Days</option>
                        <option value="last90">Last 90 Days</option>
                        <option value="year">This Year</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- History Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
                    <h2 class="text-xl font-semibold text-gray-800">Transaction History</h2>
                    <p class="text-gray-600 text-sm">{{ $transactions->count() }} records found</p>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Details</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors duration-200" data-status="{{ $transaction->status }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-12 w-10 bg-blue-100 rounded flex items-center justify-center mr-4">
                                        <i class="fas fa-book text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $transaction->buku->judul_buku ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">{{ $transaction->buku->pengarang ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-400 mt-1">Code: {{ $transaction->buku->kode_buku ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($transaction->tanggal_pinjam)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ \Carbon\Carbon::parse($transaction->tanggal_kembali)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if($transaction->tanggal_pengembalian)
                                    {{ \Carbon\Carbon::parse($transaction->tanggal_pengembalian)->format('d M Y') }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $dueDate = \Carbon\Carbon::parse($transaction->tanggal_kembali);
                                    $returnDate = $transaction->tanggal_pengembalian ? \Carbon\Carbon::parse($transaction->tanggal_pengembalian) : null;
                                    
                                    $isOverdue = !$returnDate && $dueDate->lt($now);
                                    $isLate = $returnDate && $returnDate->gt($dueDate);
                                    $isReturned = $returnDate !== null;
                                @endphp
                                
                                @if($isOverdue)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Overdue
                                    </span>
                                @elseif($isLate)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Late Return
                                    </span>
                                @elseif($isReturned)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>
                                        Returned
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-book-open mr-1"></i>
                                        Borrowed
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center py-8">
                                    <i class="fas fa-history text-5xl text-gray-300 mb-4"></i>
                                    <h3 class="text-xl font-medium text-gray-900 mb-2">No borrowing history found</h3>
                                    <p class="text-gray-500 mb-6">You haven't borrowed any books yet</p>
                                    <a href="{{ route('siswa.peminjaman') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                                        <i class="fas fa-book-open mr-2"></i>
                                        Start Borrowing Books
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Search functionality
const searchInput = document.getElementById('searchHistory');
const historyRows = document.querySelectorAll('tbody tr');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        let visibleCount = 0;
        
        historyRows.forEach(row => {
            if (row.querySelector('td:first-child')) {
                const bookDetails = row.querySelector('td:first-child').textContent.toLowerCase();
                const matches = searchTerm === '' || bookDetails.includes(searchTerm);
                row.style.display = matches ? '' : 'none';
                if (matches) visibleCount++;
            }
        });
    });
}

// Status filter functionality
const statusFilter = document.getElementById('statusFilter');
if (statusFilter) {
    statusFilter.addEventListener('change', function() {
        const selectedStatus = this.value.toLowerCase();
        let visibleCount = 0;
        
        historyRows.forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            const statusCell = row.querySelector('td:nth-child(5) span');
            let displayRow = true;
            
            if (selectedStatus && selectedStatus !== '') {
                if (selectedStatus === 'borrowed') {
                    displayRow = statusCell && statusCell.textContent.toLowerCase().includes('borrowed');
                } else if (selectedStatus === 'returned') {
                    displayRow = statusCell && statusCell.textContent.toLowerCase().includes('returned');
                } else if (selectedStatus === 'overdue') {
                    displayRow = statusCell && statusCell.textContent.toLowerCase().includes('overdue');
                } else if (selectedStatus === 'late') {
                    displayRow = statusCell && statusCell.textContent.toLowerCase().includes('late');
                }
            }
            
            row.style.display = displayRow ? '' : 'none';
            if (displayRow) visibleCount++;
        });
    });
}

// Date filter functionality
const dateFilter = document.getElementById('dateFilter');
if (dateFilter) {
    dateFilter.addEventListener('change', function() {
        const selectedRange = this.value;
        const now = new Date();
        
        historyRows.forEach(row => {
            if (selectedRange && selectedRange !== '') {
                const borrowDateText = row.querySelector('td:nth-child(2)').textContent.trim();
                const borrowDate = new Date(borrowDateText);
                
                let showRow = false;
                
                switch(selectedRange) {
                    case 'last7':
                        if ((now - borrowDate) <= 7 * 24 * 60 * 60 * 1000) showRow = true;
                        break;
                    case 'last30':
                        if ((now - borrowDate) <= 30 * 24 * 60 * 60 * 1000) showRow = true;
                        break;
                    case 'last90':
                        if ((now - borrowDate) <= 90 * 24 * 60 * 60 * 1000) showRow = true;
                        break;
                    case 'year':
                        if (borrowDate.getFullYear() === now.getFullYear()) showRow = true;
                        break;
                    default:
                        showRow = true;
                }
                
                row.style.display = showRow ? '' : 'none';
            } else {
                row.style.display = '';
            }
        });
    });
}
</script>
@endpush