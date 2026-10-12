<nav x-data="{ open: false }" class="bg-[#991b1b] border-b border-red-900 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('student.dashboard') }}">
                        <div class="flex items-center gap-2">
                            <div class="w-10 h-10 rounded-full bg-amber-400 flex items-center justify-center">
                                <svg class="w-6 h-6 text-[#991b1b]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-xl font-extrabold text-white">SCPS</span>
                                <p class="text-[10px] text-gray-300 -mt-1">School Contribution</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('admin.dashboard') ? 'text-white border-amber-400' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.tokens') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('admin.tokens') ? 'text-white border-amber-400' : '' }}">
                        Token Management
                    </a>
                    <a href="{{ route('admin.students') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('admin.students') ? 'text-white border-amber-400' : '' }}">
                        Students
                    </a>
                    <a href="{{ route('admin.transactions') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('admin.transactions') ? 'text-white border-amber-400' : '' }}">
                        Transactions
                    </a>
                    <a href="{{ route('admin.reports') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('admin.reports') ? 'text-white border-amber-400' : '' }}">
                        Reports
                    </a>
                    @else
                    <a href="{{ route('student.dashboard') }}" class="relative inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.dashboard') ? 'text-white border-amber-400' : '' }}">
                        <span>Dashboard</span>
                        
                        @if(auth()->check() && auth()->user()->role === 'student' && ($upcomingEventsCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 bg-amber-500 text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center animate-pulse border-2 border-[#991b1b]">
                            {{ $upcomingEventsCount > 9 ? '9+' : $upcomingEventsCount }}
                        </span>
                        @endif
                    </a>
                    <a href="{{ route('student.wallet') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.wallet') ? 'text-amber-400 border-amber-400 font-bold' : '' }}">
                        Wallet
                    </a>
                    <a href="{{ route('student.payment') }}" class="relative inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.payment') ? 'text-white border-amber-400' : '' }}">
                        <span>Payments</span>

                        @if(auth()->check() && auth()->user()->role === 'student' && ($pendingPaymentCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center animate-pulse border-2 border-[#991b1b]">
                            {{ $pendingPaymentCount > 9 ? '9+' : $pendingPaymentCount }}
                        </span>
                        @endif
                    </a>
                    <a href="{{ route('student.transactions') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.transactions') ? 'text-white border-amber-400' : '' }}">
                        Transactions
                    </a>
                    <a href="{{ route('student.reports') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.reports') ? 'text-white border-amber-400' : '' }}">
                        Reports
                    </a>
                    <a href="{{ route('student.history') }}" class="inline-flex items-center px-3 py-2 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-300 hover:text-white hover:border-amber-400 transition {{ request()->routeIs('student.history') ? 'text-white border-amber-400' : '' }}">
                        History
                    </a>
                    @endif
                </div>
            </div>

            <!-- User Menu -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex items-center gap-3">
                    
                    <!-- ✅ FIXED: Profile link ONLY for students -->
                    @if(auth()->user()->role === 'student')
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
                    <!-- Admin just shows name without profile link -->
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

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-md flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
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
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Dashboard</a>
            <a href="{{ route('admin.tokens') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Token Management</a>
            <a href="{{ route('admin.students') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Students</a>
            <a href="{{ route('admin.transactions') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Transactions</a>
            <a href="{{ route('admin.reports') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Reports</a>
            @else
            <a href="{{ route('student.dashboard') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Dashboard</a>
            <a href="{{ route('student.wallet') }}" class="block px-4 py-2 text-base font-medium text-amber-400 hover:text-amber-300 hover:bg-red-900 font-bold transition">Wallet</a>
            <a href="{{ route('student.payment') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Payments</a>
            <a href="{{ route('student.transactions') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Transactions</a>
            <a href="{{ route('student.reports') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">Reports</a>
            <a href="{{ route('student.history') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">History</a>
            <!-- ✅ Profile link in mobile menu ONLY for students -->
            <a href="{{ route('student.profile') }}" class="block px-4 py-2 text-base font-medium text-gray-300 hover:text-white hover:bg-red-900 transition">My Profile</a>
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