 @extends('layouts.app')

@section('title', 'Login - Library Management System')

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
               class="px-5 py-2 text-blue-600 bg-white border border-white rounded-lg hover:bg-blue-50 hover:border-blue-200 transition-all duration-200 font-medium">
                Login
            </a>
            <a href="/register" 
               class="px-5 py-2 text-white/90 border border-white/50 rounded-lg hover:text-blue-600 hover:bg-white hover:border-white transition-all duration-200">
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
                        <i class="fas fa-book-open text-blue-600 text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">Welcome Back</h1>
                    <p class="text-gray-600">Sign in to your library account</p>
                </div>
            
            <!-- Error Alert -->
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Role Selection -->
                <div class="flex gap-3 mb-6">
                    <button type="button" class="flex-1 bg-blue-50 border-2 border-blue-500 text-blue-600 py-3 px-4 rounded-xl transition-all duration-200" onclick="selectRole('admin')">
                        <i class="fas fa-user-shield block text-xl mb-1 mx-auto"></i>
                        <div class="font-semibold">Admin</div>
                        <small class="text-gray-600">Staff access</small>
                    </button>
                    <button type="button" class="flex-1 bg-white border-2 border-gray-200 text-gray-600 py-3 px-4 rounded-xl transition-all duration-200" onclick="selectRole('student')">
                        <i class="fas fa-user-graduate block text-xl mb-1 mx-auto"></i>
                        <div class="font-semibold">Student</div>
                        <small class="text-gray-600">Member access</small>
                    </button>
                    <input type="hidden" name="role" id="roleInput" value="admin">
                </div>
                
                <!-- Username/Email -->
                <div class="mb-4">
                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" id="username" name="username" 
                           placeholder="Username or Email" required autofocus>
                </div>
                
                <!-- Password -->
                <div class="mb-4">
                    <input type="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" id="password" name="password" 
                           placeholder="Password" required>
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <input type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" id="remember" name="remember">
                        <label class="ml-2 block text-sm text-gray-700" for="remember">Remember me</label>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-xl transition-all duration-200 hover:shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </button>
            </form>
            
            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-600 mb-2">Don't have an account?</p>
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium transition-colors duration-200">Create Student Account</a>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRole(role) {
        const adminBtn = document.querySelector('[onclick*="selectRole(\'admin\')"]');
        const studentBtn = document.querySelector('[onclick*="selectRole(\'student\')"]');
        
        if (role === 'admin') {
            adminBtn.classList.add('active');
            adminBtn.classList.remove('bg-white', 'border-gray-200', 'text-gray-600');
            adminBtn.classList.add('bg-blue-50', 'border-blue-500', 'text-blue-600');
            
            studentBtn.classList.remove('active');
            studentBtn.classList.remove('bg-blue-50', 'border-blue-500', 'text-blue-600');
            studentBtn.classList.add('bg-white', 'border-gray-200', 'text-gray-600');
        } else {
            studentBtn.classList.add('active');
            studentBtn.classList.remove('bg-white', 'border-gray-200', 'text-gray-600');
            studentBtn.classList.add('bg-blue-50', 'border-blue-500', 'text-blue-600');
            
            adminBtn.classList.remove('active');
            adminBtn.classList.remove('bg-blue-50', 'border-blue-500', 'text-blue-600');
            adminBtn.classList.add('bg-white', 'border-gray-200', 'text-gray-600');
        }
        
        document.getElementById('roleInput').value = role;
    }
</script>
@endsection