@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">System Reports</h2>
        <p class="text-gray-300 text-sm mt-1">Analytics and financial overview</p>
    </div>
    <button class="bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold px-6 py-2.5 rounded-lg transition shadow-md flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg>
        Export Report
    </button>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-semibold">Total Revenue</p>
                <p class="text-3xl font-extrabold text-green-600 mt-1">₱{{ number_format($totalRevenue, 2) }}</p>
                <p class="text-xs text-green-500 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    18% this month
                </p>
            </div>
            <div class="bg-green-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-semibold">Tokens Circulating</p>
                <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format($totalTokens, 0) }}</p>
                <p class="text-xs text-amber-500 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    12% increase
                </p>
            </div>
            <div class="bg-amber-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-semibold">Active Students</p>
                <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $totalStudents }}</p>
                <p class="text-xs text-blue-500 mt-2">Verified accounts</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500 text-sm font-semibold">Total Transactions</p>
                <p class="text-3xl font-extrabold text-purple-600 mt-1">{{ $totalTransactions }}</p>
                <p class="text-xs text-purple-500 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    24% increase
                </p>
            </div>
            <div class="bg-purple-100 p-3 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Payment Categories -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-[#0a1a4a]">Payment by Event</h3>
            <button class="text-xs text-amber-600 font-semibold hover:text-amber-700">Export</button>
        </div>
        <div class="space-y-3">
            @forelse($paymentByEvent as $item)
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-semibold text-gray-700">{{ $item->event->title ?? 'Unknown Event' }}</span>
                    <span class="font-bold text-[#0a1a4a]">{{ number_format($item->total, 0) }} TKN</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-amber-400 to-amber-600 h-2 rounded-full" style="width: {{ min(($item->total / max($paymentByEvent->first()->total, 1)) * 100, 100) }}%"></div>
                </div>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">No payment data yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Token Distribution -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-[#0a1a4a]">Token Distribution</h3>
            <button class="text-xs text-amber-600 font-semibold hover:text-amber-700">Export</button>
        </div>
        <div class="grid grid-cols-2 gap-4">
            @foreach($tokenDistribution as $range => $count)
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                <p class="text-xs text-gray-500 font-semibold">{{ $range }} Tokens</p>
                <p class="text-2xl font-extrabold text-[#0a1a4a] mt-1">{{ $count }}</p>
                <p class="text-xs text-gray-500">students</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Student Growth -->
<div class="bg-white rounded-2xl shadow-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-bold text-[#0a1a4a]">Student Growth (Last 6 Months)</h3>
        <button class="text-xs text-amber-600 font-semibold hover:text-amber-700">Export</button>
    </div>
    <div class="flex items-end justify-between h-48 gap-2">
        @foreach($monthlyGrowth as $month)
        <div class="flex-1 flex flex-col items-center">
            <div class="w-full bg-gradient-to-t from-[#0a1a4a] to-blue-500 rounded-t-lg transition-all hover:from-amber-400 hover:to-amber-600" style="height: {{ max(($month['count'] / max(collect($monthlyGrowth)->max('count'), 1)) * 100, 5) }}%"></div>
            <p class="text-xs font-bold text-[#0a1a4a] mt-2">{{ $month['count'] }}</p>
            <p class="text-xs text-gray-500">{{ $month['month'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection