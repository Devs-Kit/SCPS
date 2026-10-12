@extends('layouts.app')

@section('header')
<h2 class="text-3xl font-extrabold text-white">Payment History</h2>
@endsection

@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md">
    <p class="font-bold">Success!</p>
    <p>{{ session('success') }}</p>
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-semibold">Total Spent</p>
        <p class="text-3xl font-extrabold text-green-600 mt-1">₱{{ number_format($totalSpent, 2) }}</p>
        <p class="text-xs text-gray-400 mt-1">All time</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-semibold">Total Payments</p>
        <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $myContributions->total() }}</p>
        <p class="text-xs text-gray-400 mt-1">Transactions</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500">
        <p class="text-gray-500 text-sm font-semibold">Current Balance</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format($wallet->token_balance ?? 0, 0) }}</p>
        <p class="text-xs text-gray-400 mt-1">Tokens available</p>
    </div>
</div>

<!-- Payment History Table -->
<div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-200 bg-[#0a1a4a]">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            All Payment Records
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Event/Payment</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tokens Used</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount (₱)</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($myContributions as $contribution)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $contribution->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-[#0a1a4a]">
                            {{ $contribution->event->title ?? 'General Payment' }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $contribution->event->description ?? 'Token payment' }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-extrabold text-amber-600">
                            {{ number_format($contribution->amount, 0) }} TKN
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">
                        ₱{{ number_format($contribution->amount * 5, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        <code class="text-xs bg-gray-100 px-2 py-1 rounded font-mono">
                            {{ Str::limit($contribution->blockchain_hash, 15) }}
                        </code>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Paid
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="text-lg font-semibold">No payment history yet</p>
                        <p class="text-sm">Your payment records will appear here once you make your first contribution.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6 border-t border-gray-200">
        {{ $myContributions->links() }}
    </div>
</div>
@endsection