@extends('layouts.app')

@section('header')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Token Management</h2>
        <p class="text-gray-300 text-sm mt-1">Add or deduct tokens from student accounts</p>
    </div>
    <div class="bg-white/10 backdrop-blur rounded-xl px-6 py-3 border border-white/20 flex items-center gap-3">
        <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <p class="text-gray-300 text-xs uppercase tracking-wide font-semibold">Total Tokens in System</p>
            <p class="text-2xl font-extrabold text-amber-400">{{ number_format($totalTokens, 0) }} <span class="text-sm text-gray-400">TKN</span></p>
        </div>
    </div>
</div>
@endsection

@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md flex items-start gap-3">
    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
    </svg>
    <div>
        <p class="font-bold">Success!</p>
        <p>{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md flex items-start gap-3">
    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
    </svg>
    <div>
        <p class="font-bold">Error!</p>
        <p>{{ session('error') }}</p>
    </div>
</div>
@endif

<!-- Pending Top-Up Requests Section -->
@if(isset($pendingRequests) && $pendingRequests->count() > 0)
<div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-[#0a1a4a] flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Pending Top-Up Requests ({{ $pendingRequests->count() }})
        </h3>
        <a href="{{ route('admin.topup-requests') }}" class="text-sm text-amber-600 hover:text-amber-700 font-semibold">View All →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Peso Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tokens Requested</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Requested At</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pendingRequests as $req)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-[#0a1a4a]">{{ $req->user->name }}</div>
                        <div class="text-xs text-gray-500">{{ $req->user->school_id }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">₱{{ number_format($req->peso_amount, 2) }}</td>
                    <td class="px-6 py-4 text-sm font-extrabold text-amber-600">{{ number_format($req->tokens_requested, 0) }} TKN</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $req->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <form action="{{ route('admin.approve-topup', $req->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold px-3 py-1.5 rounded text-xs flex items-center gap-1 transition" onclick="return confirm('Approve and add {{ $req->tokens_requested }} tokens to {{ $req->user->name }}?')">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.reject-topup', $req->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 font-bold px-3 py-1.5 rounded text-xs transition" onclick="return confirm('Reject this request?')">
                                    Reject
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Main Grid: Table + Form -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Student Token Balances Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-[#0a1a4a] flex justify-between items-center">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Student Token Balances
                </h3>
                <span class="text-xs text-amber-400 font-semibold bg-amber-400/10 px-3 py-1 rounded-full border border-amber-400/20">1 Token = ₱{{ number_format(config('scps.token_rate', 5), 2) }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Student ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Student Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Current Tokens</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peso Value</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($wallets as $wallet)
                        <!-- Added onclick to fill form -->
                        <tr class="hover:bg-blue-50/50 transition duration-150 cursor-pointer" onclick="openAddTokenModal('{{ $wallet->user->school_id }}', '{{ addslashes($wallet->user->name) }}', {{ $wallet->token_balance }})">
                            <td class="px-6 py-4 text-sm font-bold text-[#0a1a4a]">{{ $wallet->user->school_id }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $wallet->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $wallet->user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-lg font-extrabold text-amber-600">{{ number_format($wallet->token_balance, 0) }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-green-600">{{ number_format($wallet->token_balance * config('scps.token_rate', 5), 2) }}</td>
                            <td class="px-6 py-4">
                                <button type="button" class="text-xs bg-amber-100 hover:bg-amber-200 text-amber-700 font-bold px-3 py-1.5 rounded transition" onclick="event.stopPropagation(); openAddTokenModal('{{ $wallet->user->school_id }}', '{{ addslashes($wallet->user->name) }}', {{ $wallet->token_balance }})">
                                    Add Tokens
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <p class="font-semibold">No student wallets found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($wallets->hasPages())
            <div class="p-6 border-t border-gray-200 bg-gray-50">
                {{ $wallets->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Add Tokens Form -->
    <div>
        <div class="bg-white rounded-2xl shadow-xl p-6 lg:sticky lg:top-6">
            <h3 class="text-xl font-bold text-[#0a1a4a] mb-4 flex items-center gap-2" id="formHeader">
                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Add Tokens to Student
            </h3>
            
            <form action="{{ route('admin.addTokens') }}" method="POST" id="addTokenForm">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Student ID</label>
                    <input type="text" name="school_id" id="school_id" placeholder="e.g., STU-2024-001" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none transition">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Student Name</label>
                    <input type="text" id="student_name" readonly
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-gray-50 text-gray-600 cursor-not-allowed" placeholder="Auto-filled from table">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Current Balance</label>
                    <input type="text" id="current_balance" readonly
                        class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm bg-gray-50 text-gray-600 cursor-not-allowed font-mono" placeholder="0">
                </div>

                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Amount ()</label>
                            <!-- Changed name to 'amount' to match Controller validation -->
                            <input type="number" name="amount" id="amount" min="1" step="0.01" 
                                class="w-full border border-amber-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition font-mono"
                                placeholder="0.00"
                                oninput="calculateFromPesos()">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tokens to Add</label>
                            <input type="number" name="tokens_to_add" id="tokens_to_add" min="1" step="1" 
                                class="w-full border border-amber-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition font-mono"
                                placeholder="0"
                                oninput="calculateFromTokens()">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Type in either field to auto-calculate the other.
                    </p>
                </div>

                <!-- Added missing New Balance Preview -->
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mt-4">
                    <p class="text-xs text-amber-700 font-semibold mb-1">New Balance After Adding:</p>
                    <p class="text-2xl font-extrabold text-amber-600" id="new_balance_display">0 TKN</p>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Notes (Optional)</label>
                    <textarea name="notes" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none transition" rows="2" placeholder="e.g., Cash payment at cashier"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="clearForm()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-2.5 rounded-lg transition">
                        Clear
                    </button>
                    <button type="submit" class="flex-[2] bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Add Tokens
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Fixed JS Syntax
const TOKEN_RATE = {{ config('scps.token_rate', 5) }};

function openAddTokenModal(schoolId, name, balance) {
    document.getElementById('school_id').value = schoolId;
    document.getElementById('student_name').value = name;

    const currentBalance = parseFloat(balance) || 0;
    document.getElementById('current_balance').value = currentBalance;

    // Reset calculation fields
    document.getElementById('tokens_to_add').value = '';
    document.getElementById('amount').value = '';
    updateNewBalance(currentBalance, 0);

    // Add visual feedback
    const balanceField = document.getElementById('current_balance');
    balanceField.classList.add('bg-amber-50', 'border-amber-300', 'text-amber-700', 'font-bold');
    balanceField.classList.remove('bg-gray-50', 'text-gray-600', 'cursor-not-allowed');

    // Scroll to form on mobile
    if (window.innerWidth < 1024) {
        document.getElementById('addTokenForm').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    document.getElementById('tokens_to_add').focus();

    // Reset header
    document.getElementById('formHeader').innerHTML = `
        <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Add Tokens to Student
    `;
    document.getElementById('formHeader').classList.remove('text-green-600');
}

function fillRequestForm(schoolId, name, tokens, pesos, currentBalance) {
    document.getElementById('school_id').value = schoolId;
    document.getElementById('student_name').value = name;
    document.getElementById('current_balance').value = currentBalance || 0;
    document.getElementById('tokens_to_add').value = tokens;
    document.getElementById('amount').value = pesos;

    updateNewBalance(parseFloat(currentBalance) || 0, parseFloat(tokens) || 0);

    document.getElementById('addTokenForm').scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });

    document.getElementById('formHeader').innerHTML = `
        <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        Processing Request for ${name}
    `;
    document.getElementById('formHeader').classList.add('text-green-600');
}

function calculateFromTokens() {
    const current = parseFloat(document.getElementById('current_balance').value) || 0;
    const toAdd = parseFloat(document.getElementById('tokens_to_add').value) || 0;

    if (toAdd > 0) {
        // Calculate pesos from tokens: tokens * rate
        const pesos = toAdd * TOKEN_RATE;
        document.getElementById('amount').value = pesos.toFixed(2);
    } else {
        document.getElementById('amount').value = '';
    }
    updateNewBalance(current, toAdd);
}

function calculateFromPesos() {
    const current = parseFloat(document.getElementById('current_balance').value) || 0;
    const pesos = parseFloat(document.getElementById('amount').value) || 0;

    if (pesos > 0) {
        // Calculate tokens from pesos: pesos / rate (rounded to nearest whole token)
        const tokens = Math.round(pesos / TOKEN_RATE);
        document.getElementById('tokens_to_add').value = tokens;
        updateNewBalance(current, tokens);
    } else {
        document.getElementById('tokens_to_add').value = '';
        updateNewBalance(current, 0);
    }
}

function updateNewBalance(current, toAdd) {
    const newBalance = current + toAdd;
    // Fixed missing element reference
    const display = document.getElementById('new_balance_display');
    if(display) {
        display.textContent = newBalance.toLocaleString() + ' TKN';
    }
}

function clearForm() {
    document.getElementById('addTokenForm').reset();
    document.getElementById('student_name').value = '';
    document.getElementById('current_balance').value = '';

    const balanceField = document.getElementById('current_balance');
    balanceField.classList.remove('bg-amber-50', 'border-amber-300', 'text-amber-700', 'font-bold');
    balanceField.classList.add('bg-gray-50', 'text-gray-600', 'cursor-not-allowed');

    document.getElementById('new_balance_display').textContent = '0 TKN';

    document.getElementById('formHeader').innerHTML = `
        <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Add Tokens to Student
    `;
    document.getElementById('formHeader').classList.remove('text-green-600');
}
</script>
@endsection