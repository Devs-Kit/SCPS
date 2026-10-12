@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">My Profile</h2>
        <p class="text-gray-300 text-sm mt-1">Update your personal information</p>
    </div>
</div>
@endsection

@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md">
    <p class="font-bold">Success!</p>
    <p>{{ session('success') }}</p>
</div>
@endif

@if($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md">
    <p class="font-bold">Error!</p>
    <ul class="list-disc list-inside">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="max-w-4xl mx-auto">
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-red-600 to-red-700 p-6">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full bg-white flex items-center justify-center text-3xl font-bold text-red-600">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-white">{{ $user->name }}</h3>
                    <p class="text-red-100">{{ $user->email }}</p>
                    <span class="inline-block mt-2 px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="p-6">
            <form action="{{ route('student.profile.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                    </div>

                    <!-- School ID (Read-only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">School ID</label>
                        <input type="text" value="{{ $user->school_id }}" readonly
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 text-gray-500 cursor-not-allowed">
                        <p class="text-xs text-gray-500 mt-1">School ID cannot be changed</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                    </div>

                    <!-- Course -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Course</label>
                        <select name="course" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                            <option value="">Select Course</option>
                            <option value="BSIT" {{ old('course', $user->course) == 'BSIT' ? 'selected' : '' }}>BSIT</option>
                            <option value="BASS" {{ old('course', $user->course) == 'BASS' ? 'selected' : '' }}>BASS</option>
                            <option value="BAP" {{ old('course', $user->course) == 'BAP' ? 'selected' : '' }}>BAP</option>
                            <option value="BAEL" {{ old('course', $user->course) == 'BAEL' ? 'selected' : '' }}>BAEL</option>
                            <option value="BSMATH" {{ old('course', $user->course) == 'BSMATH' ? 'selected' : '' }}>BSMATH</option>
                        </select>
                    </div>

                    <!-- Section -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Section</label>
                        <select name="section" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition">
                            <option value="">Select Section</option>
                            <option value="1A" {{ old('section', $user->section) == '1A' ? 'selected' : '' }}>1A</option>
                            <option value="1B" {{ old('section', $user->section) == '1B' ? 'selected' : '' }}>1B</option>
                            <option value="1C" {{ old('section', $user->section) == '1C' ? 'selected' : '' }}>1C</option>
                            <option value="1D" {{ old('section', $user->section) == '1D' ? 'selected' : '' }}>1D</option>
                            <option value="2A" {{ old('section', $user->section) == '2A' ? 'selected' : '' }}>2A</option>
                            <option value="2B" {{ old('section', $user->section) == '2B' ? 'selected' : '' }}>2B</option>
                            <option value="2C" {{ old('section', $user->section) == '2C' ? 'selected' : '' }}>2C</option>
                            <option value="2D" {{ old('section', $user->section) == '2D' ? 'selected' : '' }}>2D</option>
                            <option value="3A" {{ old('section', $user->section) == '3A' ? 'selected' : '' }}>3A</option>
                            <option value="3B" {{ old('section', $user->section) == '3B' ? 'selected' : '' }}>3B</option>
                            <option value="3C" {{ old('section', $user->section) == '3C' ? 'selected' : '' }}>3C</option>
                            <option value="3D" {{ old('section', $user->section) == '3D' ? 'selected' : '' }}>3D</option>
                            <option value="4A" {{ old('section', $user->section) == '4A' ? 'selected' : '' }}>4A</option>
                            <option value="4B" {{ old('section', $user->section) == '4B' ? 'selected' : '' }}>4B</option>
                            <option value="4C" {{ old('section', $user->section) == '4C' ? 'selected' : '' }}>4C</option>
                            <option value="4D" {{ old('section', $user->section) == '4D' ? 'selected' : '' }}>4D</option>
                        </select>
                    </div>

                    <!-- Last Updated -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Last Updated</label>
                        <input type="text" value="{{ $user->updated_at->format('M d, Y \a\t g:i A') }}" readonly
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 text-gray-500">
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-6">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600">
                            <svg class="w-5 h-5 inline-block mr-1 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Please update your information yearly to keep your records current.
                        </p>
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg transition shadow-md flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Update Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Additional Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Wallet Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-sm font-semibold text-gray-500">Token Balance</h4>
                <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-2xl font-bold text-amber-600">{{ number_format($user->wallet->token_balance ?? 0, 0) }} TKN</p>
        </div>

        <!-- Total Payments -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-sm font-semibold text-gray-500">Total Payments</h4>
                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-2xl font-bold text-green-600">₱{{ number_format($user->transactions()->where('type', 'payment')->sum('peso_amount'), 2) }}</p>
        </div>

        <!-- Member Since -->
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-sm font-semibold text-gray-500">Member Since</h4>
                <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-2xl font-bold text-blue-600">{{ $user->created_at->format('Y') }}</p>
        </div>
    </div>
</div>
@endsection