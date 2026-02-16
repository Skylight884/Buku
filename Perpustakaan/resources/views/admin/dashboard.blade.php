@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 flex">
    <!-- Sidebar -->
    <div class="w-64 bg-white shadow-lg min-h-screen border-r border-gray-200">
        <div class="p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Library Admin</h2>
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 rounded-lg font-medium">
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
                <a href="{{ route('admin.anggota') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    <i class="fas fa-users"></i>
                    Members
                </a>
            </nav>
            
            <!-- Logout Button in Sidebar -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-auto">
        <!-- Top Navigation -->
        <div class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-600">Overview of your library management system</p>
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

        <!-- Stats Cards -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Total Books</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalBooks }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-book text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Members</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalMembers }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">Transactions</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalTransactions }}</p>
                        </div>
                        <div class="bg-yellow-100 p-3 rounded-lg">
                            <i class="fas fa-exchange-alt text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm font-medium">System Uptime</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1">24/7</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-server text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Quick Actions -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-xl font-semibold text-gray-800 mb-6">Quick Actions</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <a href="{{ route('admin.buku.create') }}" class="flex items-center gap-4 p-4 bg-gray-50 hover:bg-blue-50 rounded-lg border border-gray-200 hover:border-blue-200 transition-all duration-200 group">
                                <div class="bg-blue-100 p-3 rounded-lg group-hover:bg-blue-200 transition-colors duration-200">
                                    <i class="fas fa-plus-circle text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Add New Book</h4>
                                    <p class="text-gray-600 text-sm">Register a new book in the system</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.transaksi.create') }}" class="flex items-center gap-4 p-4 bg-gray-50 hover:bg-green-50 rounded-lg border border-gray-200 hover:border-green-200 transition-all duration-200 group">
                                <div class="bg-green-100 p-3 rounded-lg group-hover:bg-green-200 transition-colors duration-200">
                                    <i class="fas fa-file-invoice text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">New Transaction</h4>
                                    <p class="text-gray-600 text-sm">Create borrowing transaction</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.anggota') }}" class="flex items-center gap-4 p-4 bg-gray-50 hover:bg-purple-50 rounded-lg border border-gray-200 hover:border-purple-200 transition-all duration-200 group">
                                <div class="bg-purple-100 p-3 rounded-lg group-hover:bg-purple-200 transition-colors duration-200">
                                    <i class="fas fa-user-friends text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Manage Members</h4>
                                    <p class="text-gray-600 text-sm">View and manage student accounts</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('admin.buku.index') }}" class="flex items-center gap-4 p-4 bg-gray-50 hover:bg-indigo-50 rounded-lg border border-gray-200 hover:border-indigo-200 transition-all duration-200 group">
                                <div class="bg-indigo-100 p-3 rounded-lg group-hover:bg-indigo-200 transition-colors duration-200">
                                    <i class="fas fa-book-open text-indigo-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">Book Catalog</h4>
                                    <p class="text-gray-600 text-sm">Browse all books in library</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Side Panels -->
                <div class="space-y-6">
                    <!-- Recent Activity -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-book text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">5 new books added</p>
                                    <p class="text-sm text-gray-600">Today</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3 p-3 bg-green-50 rounded-lg">
                                <div class="bg-green-100 p-2 rounded-lg">
                                    <i class="fas fa-exchange-alt text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">12 transactions processed</p>
                                    <p class="text-sm text-gray-600">This week</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-3 p-3 bg-purple-50 rounded-lg">
                                <div class="bg-purple-100 p-2 rounded-lg">
                                    <i class="fas fa-users text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">3 new members registered</p>
                                    <p class="text-sm text-gray-600">This month</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Status Tabs -->
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Library Metrics</h3>
                        
                        <!-- Tab Navigation -->
                        <div class="flex border-b border-gray-200 mb-4">
                            <button class="tab-btn active px-4 py-2 text-sm font-medium text-blue-600 border-b-2 border-blue-600" data-tab="overdue">
                                Overdue
                            </button>
                            <button class="tab-btn px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700" data-tab="pending">
                                Pending
                            </button>
                            <button class="tab-btn px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700" data-tab="active">
                                Active
                            </button>
                        </div>
                        
                        <!-- Tab Content -->
                        <div class="space-y-4">
                            <!-- Overdue Books Tab -->
                            <div class="tab-content active" id="overdue-tab">
                                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-red-100 p-2 rounded-lg">
                                            <i class="fas fa-exclamation-circle text-red-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Overdue Books</p>
                                            <p class="text-sm text-gray-600">Requires immediate attention</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-800">
                                        2
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Pending Requests Tab -->
                            <div class="tab-content hidden" id="pending-tab">
                                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-100">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-yellow-100 p-2 rounded-lg">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Pending Requests</p>
                                            <p class="text-sm text-gray-600">Awaiting approval</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-yellow-100 text-yellow-800">
                                        3
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Active Users Tab -->
                            <div class="tab-content hidden" id="active-tab">
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-100">
                                    <div class="flex items-center gap-3">
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <i class="fas fa-user-check text-green-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Active Users</p>
                                            <p class="text-sm text-gray-600">Currently online</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800">
                                        24
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Tab functionality for system status
document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Remove active classes
            tabBtns.forEach(b => {
                b.classList.remove('active', 'text-blue-600', 'border-blue-600');
                b.classList.add('text-gray-500');
            });
            tabContents.forEach(content => {
                content.classList.add('hidden');
                content.classList.remove('active');
            });
            
            // Add active classes
            this.classList.add('active', 'text-blue-600', 'border-blue-600');
            this.classList.remove('text-gray-500');
            document.getElementById(`${tabId}-tab`).classList.remove('hidden');
            document.getElementById(`${tabId}-tab`).classList.add('active');
        });
    });
});
</script>
@endpush
@endsection