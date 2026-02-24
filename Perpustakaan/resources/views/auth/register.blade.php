@extends('layouts.app')

@section('title', 'Register - Library Management System')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-600 via-blue-400 to-white">
    <!-- Guest Navbar -->
    <header class="absolute top-0 right-0 w-full z-10">
        <nav class="flex justify-end gap-4 px-8 py-6 text-sm">
            <a href="/" 
               class="px-5 py-2 text-white/90 border border-white/50 rounded-lg hover:text-blue-600 hover:bg-white hover:border-white transition-all duration-200">
                Home
            </a>
            <a href="/login" 
               class="px-5 py-2 text-white/90 border border-white/50 rounded-lg hover:text-blue-600 hover:bg-white hover:border-white transition-all duration-200">
                Login
            </a>
            <a href="/register" 
               class="px-5 py-2 text-blue-600 bg-white border border-white rounded-lg hover:bg-blue-50 hover:border-blue-200 transition-all duration-200 font-medium">
                Register
            </a>
        </nav>
    </header>
    
    <!-- Main Content -->
    <div class="min-h-screen flex items-center justify-center p-6 pt-24">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <!-- Header Section -->
                <div class="text-center mb-8">
                    <div class="mx-auto bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-user-plus text-blue-600 text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Student Registration</h1>
                    <p class="text-gray-600">Please fill in your details to register</p>
                </div>
            
            <!-- Error Alert -->
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" name="role" value="student">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="NIS (Student ID)" required>
                    @error('nis')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Full Name" required>
                    @error('name')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>  
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Class" required>
                    @error('kelas')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Major</label>
                    <select name="jurusan" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" required>
                        <option value="">Select Major</option>
                        <option value="Rekayasa Perangkat Lunak" {{ old('jurusan') == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                        <option value="Transmisi" {{ old('jurusan') == 'Transmisi' ? 'selected' : '' }}>Transmisi</option>
                        <option value="Teknik Jaringan Komputer" {{ old('jurusan') == 'Teknik Jaringan Komputer' ? 'selected' : '' }}>Teknik Jaringan Komputer</option>
                        <option value="Teknik Jaringan Akses" {{ old('jurusan') == 'Teknik Jaringan Akses' ? 'selected' : '' }}>Teknik Jaringan Akses</option>
                    </select>
                    @error('jurusan')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Username" required>
                    @error('username')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Email" required>
                    @error('email')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Password" required>
                    @error('password')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Confirm Password" required>
                    @error('password_confirmation')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-xl transition-all duration-200 hover:shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>
                    Register
                </button>
            </form>
            
            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-600 mb-2">Already have an account?</p>
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">Sign in here</a>
            </div>
        </div>
    </div>
</div>
@endsection
