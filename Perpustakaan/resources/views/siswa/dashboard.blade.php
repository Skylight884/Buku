@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Dashboard Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-b-2xl shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Student Dashboard</h1>
                    <p class="text-blue-100 text-lg">Manage your library activities and borrowing history</p>
                    <p class="text-blue-200 mt-2">Welcome back, {{ auth()->user()->name }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                        <a href="{{ route('siswa.profile') }}"><i class="fas fa-user text-blue-600"></i></a>
                    </div>
                    <h1>|</h1>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="w-10 h-10 bg-red-500 hover:bg-red-600 rounded-full flex items-center justify-center transition-colors duration-200" title="Logout">
                            <i class="fas fa-sign-out-alt text-white"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Loans</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalLoans }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-xl">
                        <i class="fas fa-book text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Active Loans</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $activeLoans }}</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-xl">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Returned Books</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $returnedLoans }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-xl">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Quick Actions & Current Borrowings -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Quick Access Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('siswa.peminjaman') }}" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="bg-blue-100 p-3 rounded-lg group-hover:bg-blue-200 transition-colors duration-300">
                                <i class="fas fa-book-open text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg">Borrow Books</h3>
                                <p class="text-gray-600 text-sm mt-1">Find and borrow available books</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.pengembalian') }}" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="bg-green-100 p-3 rounded-lg group-hover:bg-green-200 transition-colors duration-300">
                                <i class="fas fa-undo text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg">Return Books</h3>
                                <p class="text-gray-600 text-sm mt-1">Return borrowed books</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.profile') }}" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="bg-purple-100 p-3 rounded-lg group-hover:bg-purple-200 transition-colors duration-300">
                                <i class="fas fa-user-edit text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg">Update Profile</h3>
                                <p class="text-gray-600 text-sm mt-1">Manage your account details</p>
                            </div>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.history') }}" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                        <div class="flex items-center gap-4">
                            <div class="bg-indigo-100 p-3 rounded-lg group-hover:bg-indigo-200 transition-colors duration-300">
                                <i class="fas fa-history text-indigo-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-lg">Borrowing History</h3>
                                <p class="text-gray-600 text-sm mt-1">View your past transactions</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Current Borrowings -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-bookmark text-blue-600"></i>
                        Currently Borrowed Books
                    </h3>
                    
                    @if($activeLoans > 0)
                        <div class="space-y-4">
                            <div class="p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                                <p class="text-gray-700">
                                    You have <strong>{{ $activeLoans }}</strong> active borrowing(s). 
                                    Remember to return books on time to avoid late fees.
                                </p>
                            </div>
                            <a href="{{ route('siswa.pengembalian') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-medium">
                                <i class="fas fa-list"></i>
                                View All Borrowed Books
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-book text-5xl text-gray-300 mb-4"></i>
                            <p class="text-gray-600 mb-4">You don't have any active borrowings</p>
                            <a href="{{ route('siswa.peminjaman') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-300">
                                <i class="fas fa-plus"></i>
                                Borrow Your First Book
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Side Panels -->
            <div class="space-y-6">
                <!-- Upcoming Due Dates -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-calendar text-green-600"></i>
                        Upcoming Due Dates
                    </h3>
                    
                    @if($activeLoans > 0)
                        <div class="space-y-3">
                            <div class="p-3 bg-yellow-50 rounded-lg flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                <span class="text-sm text-yellow-800 font-medium">Attention Required</span>
                            </div>
                            
                            <div class="p-3 bg-white border border-gray-200 rounded-lg">
                                <p class="font-medium text-gray-800">Introduction to Algorithms</p>
                                <p class="text-sm text-red-600">Due: Tomorrow</p>
                            </div>
                            
                            <div class="p-3 bg-white border border-gray-200 rounded-lg">
                                <p class="font-medium text-gray-800">Web Development Basics</p>
                                <p class="text-sm text-orange-600">Due: In 5 days</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-check text-3xl text-green-500 mb-2"></i>
                            <p class="text-green-700 font-medium">No upcoming due dates</p>
                            <p class="text-gray-600 text-sm mt-1">All books returned on time</p>
                        </div>
                    @endif
                </div>

                <!-- Library Tips -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-lightbulb text-blue-600"></i>
                        Library Tips
                    </h3>
                    
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <span class="text-gray-700 text-sm">Renew books online before due date</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <span class="text-gray-700 text-sm">Check availability before visiting</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <span class="text-gray-700 text-sm">Report damaged books immediately</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-1"></i>
                            <span class="text-gray-700 text-sm">Keep your student ID handy</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection