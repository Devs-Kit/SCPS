@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">My Wallet</h2>
        <p class="text-gray-300 text-sm mt-1">Manage your tokens and request top-ups</p>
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
    <p class="font-bold">Error!</p>
    <p>{{ session('error') }}</p>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Left Column - Wallet Info & Stats -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Token Balance Card -->
        <div class="bg-white rounded-2xl shadow-xl p-6 border-t-4 border-amber-400">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Current Balance</h3>
            <div class="text-center py-4">
                <div class="text-6xl font-extrabold text-amber-600 mb-2">
                    {{ number_format($wallet->token_balance, 0) }}
                </div>
                <p class="text-gray-500 text-sm">Tokens Available</p>
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-gray-600 font-bold text-2xl">
                        ₱{{ number_format($wallet->token_balance * 5, 2) }}
                    </p>
                    <p class="text-xs text-gray-500">Peso Value (1 Token = ₱5)</p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Wallet Statistics</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                    <div>
                        <p class="text-xs text-gray-600">Total Top-ups</p>
                        <p class="text-lg font-bold text-green-600">₱{{ number_format($totalTopUp, 2) }}</p>
                    </div>
                    <svg class="w-8 h-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                    </svg>
                </div>
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                    <div>
                        <p class="text-xs text-gray-600">Total Spent</p>
                        <p class="text-lg font-bold text-red-600">₱{{ number_format($totalSpent, 2) }}</p>
                    </div>
                    <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        @if($pendingRequests->count() > 0)
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Pending Requests</h3>
            <div class="space-y-3">
                @foreach($pendingRequests as $request)
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-sm font-semibold text-amber-800">{{ number_format($request->peso_amount, 2) }}</span>
                        <span class="px-2 py-1 bg-amber-200 text-amber-800 text-xs font-bold rounded">Pending</span>
                    </div>
                    <p class="text-xs text-gray-600">{{ $request->tokens_requested }} tokens</p>
                    <p class="text-xs text-gray-500 mt-1">Requested: {{ $request->created_at->format('M d, Y') }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column - Request Top-Up & Transactions -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Request Top-Up Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h3 class="text-2xl font-bold text-[#0a1a4a] mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Request Token Top-Up
            </h3>

            <form action="{{ route('student.submit-topup') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Select Token Package</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="peso_amount" value="50" class="peer sr-only" onchange="updateCustomAmount(50)">
                            <div class="border-2 border-gray-200 rounded-lg p-4 text-center peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-50 transition">
                                <p class="text-2xl font-bold text-[#0a1a4a]">10</p>
                                <p class="text-sm text-gray-600">₱50</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="peso_amount" value="100" class="peer sr-only" onchange="updateCustomAmount(100)">
                            <div class="border-2 border-gray-200 rounded-lg p-4 text-center peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-50 transition">
                                <p class="text-2xl font-bold text-[#0a1a4a]">20</p>
                                <p class="text-sm text-gray-600">₱100</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="peso_amount" value="250" class="peer sr-only" onchange="updateCustomAmount(250)">
                            <div class="border-2 border-gray-200 rounded-lg p-4 text-center peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-50 transition">
                                <p class="text-2xl font-bold text-[#0a1a4a]">50</p>
                                <p class="text-sm text-gray-600">₱250</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="peso_amount" value="500" class="peer sr-only" onchange="updateCustomAmount(500)">
                            <div class="border-2 border-gray-200 rounded-lg p-4 text-center peer-checked:border-amber-400 peer-checked:bg-amber-50 hover:bg-gray-50 transition">
                                <p class="text-2xl font-bold text-[#0a1a4a]">100</p>
                                <p class="text-sm text-gray-600">₱500</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Custom Amount (₱)</label>
                    <input type="number"
                        name="peso_amount"
                        id="customAmount"
                        placeholder="Enter custom amount (min ₱50)"
                        min="50"
                        step="50"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none"
                        oninput="calculateTokens()">
                    <p class="text-xs text-gray-500 mt-1">Minimum: ₱50 (10 tokens)</p>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-amber-800">Tokens You'll Receive</span>
                        <span class="text-2xl font-extrabold text-amber-600" id="tokensPreview">0 TKN</span>
                    </div>
                    <p class="text-xs text-amber-600 mt-1">1 Token = ₱5</p>
                </div>

                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold py-3 rounded-lg shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Request Top-Up
                </button>
            </form>
        </div>

        <!-- Recent Transactions -->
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
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tokens</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                @if($transaction->type === 'top_up')
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Top-up</span>
                                @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Payment</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->description ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-amber-600">{{ number_format($transaction->tokens_amount, 0) }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">{{ number_format($transaction->peso_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                <p class="text-lg font-semibold">No transactions yet</p>
                                <p class="text-sm">Your transaction history will appear here.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function calculateTokens() {
        const amount = parseFloat(document.getElementById('customAmount').value) || 0;
        const tokens = Math.ceil(amount / 5);
        document.getElementById('tokensPreview').textContent = tokens + ' TKN';
    }

    function updateCustomAmount(amount) {
        document.getElementById('customAmount').value = amount;
        calculateTokens();
    }

    // Initialize
    calculateTokens();
</script>
@endsection