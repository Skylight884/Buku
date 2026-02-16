@extends('layouts.app')

@section('title', 'Return Books')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-b-2xl shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Return Books</h1>
                    <p class="text-blue-100 text-lg">Manage and return your borrowed library books</p>
                </div>
                <div class="text-blue-200 text-sm">
                    <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
                    <span class="mx-2">/</span>
                    <span class="font-medium">Return Books</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Books to Return Section -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Books to Return</h2>
                <div class="text-gray-600">
                    <span id="bookCount">{{ $borrowedBooks->count() }}</span> books pending return
                </div>
            </div>
            
            @if($borrowedBooks->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($borrowedBooks as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-gray-200 rounded-lg p-2 mr-3">
                                        <i class="fas fa-book text-gray-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $transaction->buku->judul_buku ?? 'N/A' }}
                                            <br>
                                            {{ $transaction->id_transaksi }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            Code: {{ $transaction->buku->kode_buku ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $transaction->tanggal_pinjam }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $transaction->tanggal_kembali }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <form id="returnForm" method="POST" action="{{ route('siswa.pengembalian.update', $transaction->id_transaksi) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="flex gap-3">
                                        <button type="button" id="cancelReturn" 
                                                class="flex-1 px-4 py-2 border border-gray-200 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                            Cancel
                                        </button>
                                        <button type="submit" 
                                                class="flex-1 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200">
                                            Confirm Return
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="bg-gray-50 rounded-2xl p-8 max-w-md mx-auto">
                    <div class="bg-green-100 p-4 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">All caught up!</h3>
                    <p class="text-gray-600 mb-6">You have no books to return right now</p>
                    <a href="{{ route('siswa.peminjaman') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-book-open"></i>
                        Borrow More Books
                    </a>
                </div>
            </div>
            @endif
        </div>

        <!-- Return History Section -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6">Return History</h2>
            
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-history text-4xl mb-3"></i>
                <p>Your return history will appear here after returning books</p>
            </div>
        </div>
    </div>
</div>

<!-- Return Confirmation Modal -->
<div id="returnModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 transform transition-all duration-300 scale-95 opacity-0">
        <div class="text-center">
            <div class="bg-green-100 p-3 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-undo text-green-600 text-2xl"></i>
            </div>
            
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Confirm Book Return</h3>
            
            <div class="mb-6 text-left">
                <p class="text-gray-600 mb-4">Are you sure you want to return:</p>
                <h4 id="modalBookTitle" class="font-bold text-gray-800 text-lg mb-4"></h4>
                
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                    <p class="text-sm text-blue-800 flex items-start gap-2">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <span>This action will update the book status to returned and make it available for other students.</span>
                    </p>
                </div>
            </div>
            
        
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentTransactionId = null;

// Modal controls
const modal = document.getElementById('returnModal');
const cancelBtn = document.getElementById('cancelReturn');
const confirmBtn = document.getElementById('confirmReturn');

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

// Handle return button clicks
document.querySelectorAll('.return-btn').forEach(button => {
    button.addEventListener('click', function() {
        const transactionId = this.getAttribute('data-transaction-id');
        const bookTitle = this.getAttribute('data-book-title');
        
        currentTransactionId = transactionId;
        document.getElementById('modalBookTitle').textContent = bookTitle;
        document.getElementById('transactionId').value = transactionId;
        document.getElementById('returnForm').action = `/siswa/pengembalian/${transactionId}`;
        
        // Debug: Log form details
        console.log('Form action set to:', `/siswa/pengembalian/${transactionId}`);
        console.log('Form method:', document.getElementById('returnForm').method);
        console.log('Transaction ID:', transactionId);
        
        showModal();
    });
});

// Close modal when clicking outside
modal?.addEventListener('click', function(e) {
    if (e.target === modal) {
        hideModal();
    }
});
</script>
@endpush