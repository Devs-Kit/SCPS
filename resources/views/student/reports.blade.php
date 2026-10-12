@extends('layouts.app')

@section('header')
<h2 class="text-3xl font-extrabold text-white">Financial Reports</h2>
@endsection

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm font-semibold">Total Spent</p>
        <p class="text-3xl font-extrabold text-green-600 mt-1">₱{{ number_format($totalSpent, 2) }}</p>
        <p class="text-xs text-green-500 mt-2">This semester</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-amber-500">
        <p class="text-gray-500 text-sm font-semibold">Tokens Used</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format($tokensUsed, 0) }}</p>
        <p class="text-xs text-amber-500 mt-2">This semester</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm font-semibold">Total Payments</p>
        <p class="text-3xl font-extrabold text-blue-600 mt-1">{{ $totalPayments }}</p>
        <p class="text-xs text-blue-500 mt-2">This semester</p>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
        <p class="text-gray-500 text-sm font-semibold">Tokens Added</p>
        <p class="text-3xl font-extrabold text-purple-600 mt-1">{{ number_format($wallet->token_balance ?? 0, 0) }}</p>
        <p class="text-xs text-purple-500 mt-2">Current balance</p>
    </div>
</div>

<!-- Top Expenses -->
<div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
    <h3 class="text-2xl font-bold text-[#0a1a4a] mb-6">Top Expenses</h3>
    <div class="space-y-4">
        @forelse($topExpenses as $expense)
        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-200">
            <div class="flex-1">
                <h4 class="font-bold text-[#0a1a4a]">{{ $expense->event->title ?? 'Unknown' }}</h4>
                <p class="text-sm text-gray-500">{{ $expense->created_at->format('M d, Y') }} • {{ number_format($expense->amount, 0) }} tokens</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-extrabold text-green-600">₱{{ number_format($expense->amount * 5, 2) }}</p>
            </div>
        </div>
        @empty
        <p class="text-gray-500 text-center py-4">No expenses yet.</p>
        @endforelse
    </div>
</div>

<!-- Monthly Spending Chart -->
<div class="bg-white rounded-2xl shadow-xl p-8">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-[#0a1a4a]">Monthly Spending</h3>
        <button class="text-amber-600 font-semibold hover:text-amber-700 text-sm">Export</button>
    </div>
    <div class="flex items-end justify-between h-48 gap-2">
        @foreach($monthlySpending as $month)
        <div class="flex-1 flex flex-col items-center">
            <!-- ✅ FIXED LINE: Clean and error-free calculation -->
            <div class="w-full bg-gradient-to-t from-[#0a1a4a] to-blue-500 rounded-t-lg transition-all hover:from-amber-400 hover:to-amber-600"
                style="height: {{ max(($month['amount'] / $maxAmount) * 100, 5) }}%">
            </div>
            <p class="text-xs font-bold text-[#0a1a4a] mt-2">₱{{ number_format($month['amount'], 0) }}</p>
            <p class="text-xs text-gray-500">{{ $month['month'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection