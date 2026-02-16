@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header -->
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-b-2xl shadow-lg">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Student Profile</h1>
                    <p class="text-blue-100 text-lg">Manage your personal information and account settings</p>
                </div>
                <div class="text-blue-200 text-sm">
                    <span>Dashboard</span>
                    <span class="mx-2">/</span>
                    <span class="font-medium">Profile</span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-6">
                    <div class="text-center">
                        <div class="bg-gray-200 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-gray-600 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-1">{{ $user->name }}</h3>
                        <p class="text-gray-600 mb-4">Student Account</p>
                        
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">NIS:</span>
                                <span class="font-medium">{{ $user->nis }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Class:</span>
                                <span class="font-medium">{{ $user->kelas ?? 'Not set' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Major:</span>
                                <span class="font-medium">{{ $user->jurusan ?? 'Not set' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Profile Information</h2>
                    
                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-exclamation-circle text-red-600"></i>
                                <h3 class="font-medium text-red-800">Please fix the following errors:</h3>
                            </div>
                            <ul class="mt-2 list-disc list-inside text-red-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-green-600"></i>
                                <span class="text-green-800">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif
                    
                    <form action="{{ route('siswa.profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Read-only Fields -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" 
                                       value="{{ $user->name }}" 
                                       disabled
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Name cannot be changed. Contact admin to update.</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" 
                                       value="{{ $user->email }}" 
                                       disabled
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Email cannot be changed. Contact admin to update.</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">NIS (Student ID)</label>
                                <input type="text" 
                                       id="nis" 
                                       name="nis" 
                                       value="{{ old('nis', $user->nis) }}" 
                                       disabled
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">NIS cannot be changed. Contact admin to update.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Class</label>
                                <input type="text" 
                                       id="kelas" 
                                       name="kelas" 
                                       value="{{ old('kelas', $user->kelas) }}" 
                                       disabled
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Class cannot be changed. Contact admin to update.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Major</label>
                                <input type="text" 
                                       id="jurusan" 
                                       name="jurusan" 
                                       value="{{ old('jurusan', $user->jurusan) }}" 
                                       disabled
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-600 cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Major cannot be changed. Contact admin to update.</p>
                            </div>
                        
                        
                        <!-- Editable Academic Information -->
                             <div>
                                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                                <input type="text" 
                                       id="username" 
                                       name="username" 
                                       value="{{ old('username', $user->username) }}" 
                                       required
                                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200"
                                       placeholder="Enter your new username">
                            </div>                 
                        </div>
                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                            <button type="submit" 
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Profile
                            </button>
                            
                            <a href="{{ route('siswa.dashboard') }}" 
                               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <i class="fas fa-arrow-left"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Account Security Section -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mt-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Account Security</h3>
                    
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-shield-alt text-blue-600 mt-0.5"></i>
                            <div>
                                <h4 class="font-medium text-blue-800 mb-1">Need to change password or email?</h4>
                                <p class="text-blue-700 text-sm">Contact your system administrator for account security changes. They can help you update your credentials safely.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection