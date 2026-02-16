@extends('layouts.app')

@section('title', 'Borrow Books')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-b-2xl shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Borrow Books</h1>
                    <p class="text-blue-100 text-lg">Browse and borrow available library books</p>
                </div>
                <div class="flex items-center gap-2 text-blue-200 text-sm">
                    <a href="{{ route('siswa.dashboard') }}" class="hover:text-white transition-colors duration-200 flex items-center gap-1">
                        <i class="fas fa-arrow-left text-xs"></i>
                        <span>Back to Dashboard</span>
                    </a>
                    <span>/</span>
                    <span class="font-medium">Borrow Books</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Search & Filter Section -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-8 sticky top-4 z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" 
                               id="searchInput" 
                               placeholder="Search by title, author, or book code" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div>
                    <select class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                        <option value="">All Categories</option>
                        <option value="fiction">Fiction</option>
                        <option value="non-fiction">Non-Fiction</option>
                        <option value="science">Science</option>
                        <option value="technology">Technology</option>
                    </select>
                </div>
                
                <!-- Sort Options -->
                <div>
                    <select class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                        <option value="newest">Newest</option>
                        <option value="title">Title A-Z</option>
                        <option value="popular">Most Borrowed</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Books Grid -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Available Books</h2>
                <div class="text-gray-600">
                    <span id="bookCount">{{ $availableBooks->count() }}</span> books available
                </div>
            </div>
            
            <div id="booksContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($availableBooks as $book)
                <div class="book-card bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group" 
                     data-title="{{ strtolower($book->judul_buku) }}" 
                     data-author="{{ strtolower($book->pengarang) }}" 
                     data-code="{{ $book->kode_buku }}">
                    <!-- Book Cover Placeholder -->
                    <div class="bg-gray-200 rounded-xl h-48 mb-4 flex items-center justify-center group-hover:bg-gray-300 transition-colors duration-300">
                        <i class="fas fa-book text-gray-400 text-4xl"></i>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="space-y-3">
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg group-hover:text-blue-600 transition-colors duration-200">
                                {{ $book->judul_buku }}
                            </h3>
                            <p class="text-gray-600 text-sm mt-1">by {{ $book->pengarang }}</p>
                        </div>
                        
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                {{ $book->penerbit }}
                            </span>
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                Available
                            </span>
                        </div>
                        
                        <div class="text-sm text-gray-500">
                            <span class="font-medium">Code:</span> {{ $book->kode_buku }}
                        </div>
                        
                        <!-- Borrow Button -->
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 rounded-xl transition-all duration-200 flex items-center justify-center gap-2 mt-4">
                            <i class="fas fa-book-open"></i>
                            Borrow Book
                        </button>
                    </div>
                </div>
                @empty
                <!-- Empty State -->
                <div class="col-span-full text-center py-16">
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 max-w-md mx-auto">
                        <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">No books found</h3>
                        <p class="text-gray-600 mb-6">Try adjusting your search or filter criteria</p>
                        <button id="resetFilters" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                            Reset Filters
                        </button>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Current Borrowings Section -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">My Current Borrowings</h2>
            
            @if($myTransactions->count() > 0)
            <div class="space-y-4">
                @foreach($myTransactions as $transaction)
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl border border-blue-100">
                    <div class="flex items-center gap-4">
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">{{ $transaction->buku->judul_buku ?? 'N/A' }}</h4>
                            <p class="text-sm text-gray-600">
                                Borrowed: {{ $transaction->tanggal_pinjam }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-1"></i>
                            {{ ucfirst($transaction->status) }}
                        </span>
                        <p class="text-sm text-gray-600 mt-1">
                            Due: {{ $transaction->tanggal_kembali }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-book-open text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-600">You have no active borrowings</p>
                <p class="text-gray-500 text-sm mt-1">Start borrowing books from the collection above</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Borrow Confirmation Modal -->
<div id="borrowModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold text-gray-800">Confirm Book Borrowing</h3>
                <button type="button" id="closeModal" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="flex items-center gap-4 mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-book-open text-blue-600"></i>
                </div>
                <div>
                    <p class="text-gray-600 text-sm mb-1">You are about to borrow:</p>
                    <h4 id="modalBookTitle" class="font-bold text-gray-800"></h4>
                </div>
            </div>
            
            <form id="borrowForm" method="POST" action="{{ route('siswa.peminjaman.store') }}">
                @csrf
                <input type="hidden" id="bukuIdInput" name="buku_id" value="">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Borrow Date</label>
                        <input type="date" 
                               id="borrowDate" 
                               name="tanggal_pinjam"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Return Date</label>
                        <input type="date" 
                               id="returnDate" 
                               name="tanggal_kembali"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" required>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button type="button" id="cancelBorrow" 
                            class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 font-medium">
                        Cancel
                    </button>
                    <button type="submit" id="confirmBorrow" 
                            class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 font-medium">
                        <i class="fas fa-book-open mr-2"></i>
                        Confirm Borrow
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Set default dates
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const weekFromNow = new Date();
    weekFromNow.setDate(weekFromNow.getDate() + 7);
    const weekDateString = weekFromNow.toISOString().split('T')[0];
    
    if (document.getElementById('borrowDate')) {
        document.getElementById('borrowDate').value = today;
        document.getElementById('returnDate').value = weekDateString;
    }
});

// Search functionality
const searchInput = document.getElementById('searchInput');
const bookCards = document.querySelectorAll('.book-card');
const bookCount = document.getElementById('bookCount');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        let visibleCount = 0;
        
        bookCards.forEach(card => {
            const title = card.dataset.title || '';
            const author = card.dataset.author || '';
            const code = card.dataset.code || '';
            
            const matches = searchTerm === '' || 
                          title.includes(searchTerm) || 
                          author.includes(searchTerm) || 
                          code.includes(searchTerm);
            
            card.style.display = matches ? 'block' : 'none';
            if (matches) visibleCount++;
        });
        
        if (bookCount) {
            bookCount.textContent = visibleCount;
        }
    });
}

// Reset filters
const resetFiltersBtn = document.getElementById('resetFilters');
if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener('click', function() {
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
        }
    });
}

// Borrow modal functionality
let currentBookId = null;

// Show modal when borrow button clicked
document.querySelectorAll('.book-card button').forEach((button, index) => {
    button.addEventListener('click', function() {
        const card = this.closest('.book-card');
        const title = card.querySelector('h3').textContent;
        const bookId = card.querySelector('button').closest('.book-card').dataset.code;
        
        document.getElementById('modalBookTitle').textContent = title;
        document.getElementById('bukuIdInput').value = bookId;
        showModal();
    });
});

// Modal controls
const modal = document.getElementById('borrowModal');
const cancelBtn = document.getElementById('cancelBorrow');
const confirmBtn = document.getElementById('confirmBorrow');
const closeModalBtn = document.getElementById('closeModal');

function showModal() {
    modal.classList.remove('hidden');
    setTimeout(() => {
        const modalContent = modal.querySelector('div');
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function hideModal() {
    const modalContent = modal.querySelector('div');
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

if (cancelBtn) {
    cancelBtn.addEventListener('click', hideModal);
}

if (closeModalBtn) {
    closeModalBtn.addEventListener('click', hideModal);
}

if (confirmBtn) {
    confirmBtn.addEventListener('click', function() {
        // Here you would typically send the data to your backend
        console.log('Borrowing book:', {
            bookId: currentBookId,
            borrowDate: document.getElementById('borrowDate').value,
            returnDate: document.getElementById('returnDate').value
        });
        
        // Show success message (you'd replace this with actual form submission)
        alert('Book borrowed successfully!');
        hideModal();
    });
}

// Close modal when clicking outside
modal?.addEventListener('click', function(e) {
    if (e.target === modal) {
        hideModal();
    }
});

// Date validation
const borrowDateInput = document.getElementById('borrowDate');
const returnDateInput = document.getElementById('returnDate');

if (borrowDateInput && returnDateInput) {
    borrowDateInput.addEventListener('change', validateDates);
    returnDateInput.addEventListener('change', validateDates);
    
    function validateDates() {
        const borrowDate = new Date(borrowDateInput.value);
        const returnDate = new Date(returnDateInput.value);
        
        if (returnDate <= borrowDate) {
            alert('Return date must be after borrow date.');
            const correctedDate = new Date(borrowDate);
            correctedDate.setDate(correctedDate.getDate() + 1);
            returnDateInput.value = correctedDate.toISOString().split('T')[0];
        }
    }
}
</script>
@endpush