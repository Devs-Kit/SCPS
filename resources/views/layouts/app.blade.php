<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SCPS') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js (Required for dropdowns and mobile menu) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <!-- Your Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/scps-custom.css') }}">
</head>
<body class="font-sans antialiased text-gray-900">

    <!-- ======================================================================= -->
    <!-- NAVIGATION BAR -->
    <!-- ======================================================================= -->
    <nav x-data="{ open: false }" class="navbar-custom">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <!-- Logo Section -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard') }}" class="nav-logo">
                            <div class="nav-logo-icon">
                                <!-- ✅ UPSIZED LOGO IMAGE -->
                                <img src="{{ asset('images/Logo.png') }}" alt="SCPS Logo" class="nav-logo-img">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xl font-extrabold text-white leading-tight">SCPS</span>
                                <p class="text-[10px] text-gray-300 -mt-1 leading-tight">School Contribution</p>
                            </div>
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex items-center">
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="nav-link-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                            <a href="{{ route('admin.tokens') }}" class="nav-link-custom {{ request()->routeIs('admin.tokens') ? 'active' : '' }}">Token Management</a>
                            <a href="{{ route('admin.students') }}" class="nav-link-custom {{ request()->routeIs('admin.students') ? 'active' : '' }}">Students</a>
                            <a href="{{ route('admin.transactions') }}" class="nav-link-custom {{ request()->routeIs('admin.transactions') ? 'active' : '' }}">Transactions</a>
                            <a href="{{ route('admin.reports') }}" class="nav-link-custom {{ request()->routeIs('admin.reports') ? 'active' : '' }}">Reports</a>
                        @else
                            <a href="{{ route('student.dashboard') }}" class="nav-link-custom {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">Dashboard</a>
                            <a href="{{ route('student.wallet') }}" class="nav-link-custom {{ request()->routeIs('student.wallet') ? 'active' : '' }}">Wallet</a>
                            <a href="{{ route('student.payment') }}" class="nav-link-custom {{ request()->routeIs('student.payment') ? 'active' : '' }}">Payments</a>
                            <a href="{{ route('student.transactions') }}" class="nav-link-custom {{ request()->routeIs('student.transactions') ? 'active' : '' }}">Transactions</a>
                            <a href="{{ route('student.reports') }}" class="nav-link-custom {{ request()->routeIs('student.reports') ? 'active' : '' }}">Reports</a>
                            <a href="{{ route('student.history') }}" class="nav-link-custom {{ request()->routeIs('student.history') ? 'active' : '' }}">History</a>
                        @endif
                    </div>
                </div>

                <!-- Right Side: User Menu (Token Button REMOVED) -->
                <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                    
                    <!-- Profile / Logout Section -->
                    <div class="flex items-center gap-3">
                        @if(auth()->user()->role === 'student')
                        <!-- Student Profile Link -->
                        <a href="{{ route('student.profile') }}" class="flex items-center gap-2 hover:bg-white/10 px-3 py-2 rounded-lg transition">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-amber-400">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-amber-400 flex items-center justify-center text-[#991b1b] font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </a>
                        @else
                        <!-- Admin Profile (No Link) -->
                        <div class="flex items-center gap-2 px-3 py-2">
                            <div class="text-right hidden md:block">
                                <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-amber-400">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <div class="w-8 h-8 rounded-full bg-amber-400 flex items-center justify-center text-[#991b1b] font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        </div>
                        @endif

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-md flex items-center gap-2">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-red-900 focus:outline-none transition">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#991b1b] border-t border-red-900">
            <div class="pt-2 pb-3 space-y-1">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('admin.dashboard') ? 'text-white bg-red-900 font-bold' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.tokens') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('admin.tokens') ? 'text-white bg-red-900 font-bold' : '' }}">Token Management</a>
                    <a href="{{ route('admin.students') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('admin.students') ? 'text-white bg-red-900 font-bold' : '' }}">Students</a>
                    <a href="{{ route('admin.transactions') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('admin.transactions') ? 'text-white bg-red-900 font-bold' : '' }}">Transactions</a>
                    <a href="{{ route('admin.reports') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('admin.reports') ? 'text-white bg-red-900 font-bold' : '' }}">Reports</a>
                @else
                    <a href="{{ route('student.dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.dashboard') ? 'text-white bg-red-900 font-bold' : '' }}">Dashboard</a>
                    <a href="{{ route('student.wallet') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.wallet') ? 'text-white bg-red-900 font-bold' : '' }}">Wallet</a>
                    <a href="{{ route('student.payment') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.payment') ? 'text-white bg-red-900 font-bold' : '' }}">Payments</a>
                    <a href="{{ route('student.transactions') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.transactions') ? 'text-white bg-red-900 font-bold' : '' }}">Transactions</a>
                    <a href="{{ route('student.reports') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.reports') ? 'text-white bg-red-900 font-bold' : '' }}">Reports</a>
                    <a href="{{ route('student.history') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.history') ? 'text-white bg-red-900 font-bold' : '' }}">History</a>
                    <a href="{{ route('student.profile') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition {{ request()->routeIs('student.profile') ? 'text-white bg-red-900 font-bold' : '' }}">My Profile</a>
                @endif

                <!-- Mobile Logout -->
                <div class="border-t border-red-900 pt-2 mt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 text-base font-medium text-red-300 hover:text-white hover:bg-red-800 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- ======================================================================= -->
    <!-- PAGE HEADER (Red Gradient Background) -->
    <!-- ======================================================================= -->
    @hasSection('header')
    <header class="gradient-red py-6 px-4 sm:px-6 lg:px-8 shadow-md">
        <div class="max-w-7xl mx-auto">
            @yield('header')
        </div>
    </header>
    @endif

    <!-- ======================================================================= -->
    <!-- MAIN CONTENT AREA -->
    <!-- ======================================================================= -->
    <main class="py-8 fade-in">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

</body>
</html>