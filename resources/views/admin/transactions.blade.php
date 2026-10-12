@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">All Transactions</h2>
        <p class="text-gray-300 text-sm mt-1">Monitor all payments and token top-ups across the system</p>
    </div>
</div>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-semibold">Total Transactions</p>
        <p class="text-3xl font-extrabold text-[#0a1a4a] mt-1">{{ number_format($totalTransactions, 0) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-semibold">Total Payments</p>
        <p class="text-3xl font-extrabold text-green-600 mt-1">₱{{ number_format($totalPayments, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500">
        <p class="text-gray-500 text-sm font-semibold">Tokens Circulating</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format(\App\Models\Wallet::sum('token_balance'), 0) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
        <p class="text-gray-500 text-sm font-semibold">Active Students</p>
        <p class="text-3xl font-extrabold text-purple-600 mt-1">{{ \App\Models\User::where('role', 'student')->count() }}</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
    <form method="GET" action="{{ route('admin.transactions') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Type</label>
            <select name="type" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                <option value="">All Types</option>
                <option value="payment" {{ request('type') === 'payment' ? 'selected' : '' }}>Payments</option>
                <option value="top_up" {{ request('type') === 'top_up' ? 'selected' : '' }}>Top-ups</option>
                <option value="deduction" {{ request('type') === 'deduction' ? 'selected' : '' }}>Deductions</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">From</label>
            <input type="date" name="from" value="{{ request('from') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">To</label>
            <input type="date" name="to" value="{{ request('to') }}" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-[#0a1a4a] hover:bg-[#142d7a] text-white font-bold py-2.5 rounded-lg transition">
                Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-200 bg-[#0a1a4a] flex justify-between items-center">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Transaction History
        </h3>
        <button class="bg-green-500 hover:bg-green-600 text-white font-bold px-4 py-2 rounded-lg text-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Export CSV
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Transaction ID</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount (₱)</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tokens</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4">
                        <code class="text-xs font-mono bg-gray-100 px-2 py-1 rounded">
                            {{ $transaction->transaction_id }}
                        </code>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-[#0a1a4a]">{{ $transaction->user->name ?? 'N/A' }}</div>
                        <div class="text-xs text-gray-500">{{ $transaction->user->school_id ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($transaction->type === 'payment')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Payment</span>
                        @elseif($transaction->type === 'top_up')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Top-up</span>
                        @elseif($transaction->type === 'deduction')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Deduction</span>
                        @else
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($transaction->type) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $transaction->description ?? ($transaction->event->title ?? 'N/A') }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">{{ number_format($transaction->peso_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-extrabold text-amber-600">{{ number_format($transaction->tokens_amount, 0) }}</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($transaction->status === 'completed')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Completed</span>
                        @elseif($transaction->status === 'pending')
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @else
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Failed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="text-lg font-semibold">No transactions found</p>
                        <p class="text-sm">Transactions will appear here once students make payments or admins add tokens.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-6 border-t border-gray-200">
        {{ $transactions->links() }}
    </div>
</div>
@endsection