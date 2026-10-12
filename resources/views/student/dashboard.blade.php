@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Dashboard Overview</h2>
        <p class="text-gray-300 text-sm mt-1">Welcome back! Here's your payment summary</p>
    </div>
    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" class="flex items-center space-x-2 bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold py-3 px-6 rounded-full shadow-lg transition">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-lg">₱{{ number_format($wallet->token_balance ?? 0, 0) }} Tokens</span>
        </button>

        <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-2xl border border-gray-100 p-5 z-50">
            <h3 class="text-lg font-bold text-[#0a1a4a] mb-3">Your Token Balance</h3>
            <div class="bg-amber-50 p-4 rounded-lg mb-3 border border-amber-100">
                <p class="text-xs text-gray-500 uppercase font-semibold">Available Balance</p>
                <p class="text-3xl font-extrabold text-amber-600">{{ number_format($wallet->token_balance ?? 0, 2) }} <span class="text-sm">TKN</span></p>
                <p class="text-xs text-gray-500 mt-1">1 Token = 5</p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- 1. Total Contributions -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-semibold">Total Contributions</p>
        <p class="text-3xl font-extrabold text-[#991b1b] mt-1">₱{{ number_format($totalContributed, 2) }}</p>
        <p class="text-xs text-gray-400 mt-1">This semester</p>
    </div>

    <!-- 2. Completed Payments -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-semibold">Completed Transaction</p>
        <p class="text-3xl font-extrabold text-green-600 mt-1">{{ $completedPayments }}</p>
        <p class="text-xs text-gray-400 mt-1">Successfully processed</p>
    </div>

    <!-- 3. Upcoming / Unpaid Events -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
        <p class="text-gray-500 text-sm font-semibold">Uncoming Events</p>
        <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $upcomingEventsCount }}</p>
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
@if(session('error'))
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md">
    <p class="font-bold">Notice!</p>
    <p>{{ session('error') }}</p>
</div>
@endif

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('student.payment') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg">Make Payment</h3>
                <p class="text-blue-100 text-sm mt-1">Pay for events</p>
            </div>
            <svg class="w-10 h-10 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </a>
    <a href="{{ route('student.wallet') }}" class="bg-gradient-to-br from-amber-400 to-amber-500 text-[#0a1a4a] rounded-xl shadow-lg p-6 hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg">Top Up Tokens</h3>
                <p class="text-amber-700 text-sm mt-1">Add more tokens</p>
            </div>
            <svg class="w-10 h-10 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
        </div>
    </a>
    <a href="{{ route('student.transactions') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition transform hover:-translate-y-1">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-lg">View History</h3>
                <p class="text-green-100 text-sm mt-1">Payment records</p>
            </div>
            <svg class="w-10 h-10 text-green-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
    </a>
</div>

<!-- ======================================================================= -->
<!-- ✅ EVENTS SECTION (MOVED TO TOP) -->
<!-- ======================================================================= -->
<div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
    <h3 class="text-2xl font-bold text-[#0a1a4a] mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        Events
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($upcomingEvents as $event)
        <div class="border border-gray-200 rounded-xl p-6 hover:shadow-lg transition bg-gray-50 flex flex-col relative">
            
            <!-- Status Badge -->
            @if($event->status === 'ongoing')
                <span class="absolute top-4 right-4 bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded border border-green-200">ONGOING</span>
            @else
                <span class="absolute top-4 right-4 bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded border border-blue-200">UPCOMING</span>
            @endif

            <div class="mb-2">
                <h4 class="font-bold text-lg text-[#0a1a4a]">{{ $event->title }}</h4>
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</p>
            </div>
            
            <p class="text-gray-700 text-sm mb-4 flex-grow">{{ $event->description }}</p>

            <!-- Fixed Token Amount Display -->
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                <div class="flex justify-between items-center">
                    <span class="text-sm font-semibold text-amber-800">Required Tokens:</span>
                    <span class="text-xl font-extrabold text-amber-600">{{ number_format($event->target_tokens, 0) }} TKN</span>
                </div>
                <div class="text-xs text-amber-700 mt-1 text-center">
                    Equivalent to ₱{{ number_format($event->target_tokens * 5, 2) }}
                </div>
            </div>

            <!-- PAYMENT LOGIC -->
            @if($event->status === 'ongoing')
                @php
                    $hasPaid = in_array($event->id, $paidEventIds ?? []);
                    $hasEnoughBalance = ($wallet->token_balance ?? 0) >= $event->target_tokens;
                @endphp

                @if($hasPaid)
                    <div class="mt-auto">
                        <div class="bg-green-100 text-green-700 text-center py-3 rounded-lg font-semibold text-sm border border-green-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Already Paid
                        </div>
                        <p class="text-xs text-center text-green-600 mt-2">
                            Thank you for your contribution!
                        </p>
                    </div>
                @else
                    <form action="{{ route('student.contribute') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">
                        <input type="hidden" name="amount" value="{{ $event->target_tokens }}">
                        
                        @if($hasEnoughBalance)
                            <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold py-2.5 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Pay Now
                            </button>
                        @else
                            <button type="button" disabled class="w-full bg-gray-300 text-gray-500 font-bold py-2.5 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                Insufficient Balance
                            </button>
                            <p class="text-xs text-center text-red-600 mt-2">
                                You need {{ number_format($event->target_tokens, 0) }} tokens but only have {{ number_format($wallet->token_balance ?? 0, 0) }}
                            </p>
                        @endif
                    </form>
                @endif
            @else
                <div class="mt-auto">
                    <div class="bg-gray-200 text-gray-500 text-center py-3 rounded-lg font-semibold text-sm cursor-not-allowed border border-gray-300">
                        <svg class="w-4 h-4 inline-block mr-1 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Payment Locked
                    </div>
                    <p class="text-xs text-center text-gray-400 mt-2">
                        @if($event->status === 'upcoming')
                            Payment opens when event starts
                        @else
                            Event has ended
                        @endif
                    </p>
                </div>
            @endif

        </div>
        @empty
        <div class="col-span-full text-center py-10 text-gray-500 bg-gray-50 rounded-xl">
            No events available right now.
        </div>
        @endforelse
    </div>
</div>

<!-- ======================================================================= -->
<!-- ✅ RECENT TRANSACTIONS (MOVED BELOW EVENTS) -->
<!-- ======================================================================= -->
<div class="bg-white rounded-2xl shadow-xl p-8">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-[#0a1a4a] flex items-center gap-2">
            <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Recent Transactions
        </h3>
        <a href="{{ route('student.transactions') }}" class="text-amber-600 font-semibold hover:text-amber-700 text-sm">View All →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student ID</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentTransactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-[#0a1a4a]">{{ Auth::user()->school_id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        @if($transaction->event)
                        <span class="font-semibold">{{ $transaction->event->title }}</span>
                        <span class="text-xs text-gray-400 block">Event Payment</span>
                        @elseif($transaction->customPayment)
                        <span class="font-semibold">{{ $transaction->customPayment->title }}</span>
                        <span class="text-xs text-gray-400 block">{{ $transaction->payment_category }}</span>
                        @elseif($transaction->description)
                        <span class="font-semibold">{{ $transaction->description }}</span>
                        <span class="text-xs text-gray-400 block">{{ $transaction->payment_category ?? 'General Payment' }}</span>
                        @else
                        <span class="text-gray-500">{{ $transaction->payment_category ?? 'N/A' }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">₱{{ number_format($transaction->peso_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($transaction->status === 'completed') bg-green-100 text-green-800
                            @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('student.receipt', $transaction->id) }}" class="text-amber-600 hover:text-amber-700 font-semibold text-sm">Receipt</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">No recent transactions.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection