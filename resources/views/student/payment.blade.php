@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Make Payment</h2>
        <p class="text-gray-300 text-sm mt-1">Settle your dues and manage your token payments</p>
    </div>

</div>
@endsection

@section('content')
<!-- Alerts -->
@if(session('success'))
<div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm flex items-start gap-3 fade-in">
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
<div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm flex items-start gap-3 fade-in">
    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
    </svg>
    <div>
        <p class="font-bold">Error!</p>
        <p>{{ session('error') }}</p>
    </div>
</div>
@endif

<!-- ======================================================================= -->
<!-- SECTION 1: REQUIRED CUSTOM PAYMENTS (Due Soon) -->
<!-- ======================================================================= -->
@if(isset($customPayments) && $customPayments->count() > 0)
<div class="mb-10 fade-in">
    <h3 class="text-2xl font-bold text-[#0a1a4a] mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        Required Payments (Action Needed)
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($customPayments as $payment)
        @php
        // Check if student has already paid for this custom payment
        $isAlreadyPaid = in_array($payment->id, $paidCustomPaymentIds ?? []);
        @endphp

        <div class="card-elegant border-l-4 {{ $isAlreadyPaid ? 'border-l-green-500' : 'border-l-red-500' }} p-6 relative overflow-hidden hover-lift">
            <!-- Status Badge -->
            <div class="absolute top-0 right-0 {{ $isAlreadyPaid ? 'bg-green-500' : 'bg-red-500' }} text-white text-xs font-bold px-3 py-1.5 rounded-bl-lg shadow-sm">
                @if($isAlreadyPaid)
                ✓ PAID
                @else
                {{ (int) $payment->remaining_days }} days left
                @endif
            </div>

            <div class="mb-4 pr-16">
                <span class="inline-block bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-2.5 py-1 rounded-md mb-2">
                    {{ $payment->category }}
                </span>
                <h4 class="font-bold text-lg text-[#0a1a4a]">{{ $payment->title }}</h4>
                @if($payment->description)
                <p class="text-sm text-gray-500 mt-1">{{ $payment->description }}</p>
                @endif
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-5 border border-gray-200">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">Total Amount:</span>
                    <span class="text-xl font-extrabold text-green-600">₱{{ number_format($payment->peso_amount, 2) }}</span>
                </div>
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm text-gray-600">Token Cost:</span>
                    <span class="text-lg font-bold text-amber-600">{{ $payment->token_amount }} TKN</span>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <p class="text-xs {{ $isAlreadyPaid ? 'text-green-600' : 'text-red-600' }} font-semibold flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @if($isAlreadyPaid)
                        Completed
                        @else
                        Expires: {{ \Carbon\Carbon::parse($payment->expiration_date)->format('M d, Y') }}
                        @endif
                    </p>
                </div>
            </div>

            <form action="{{ route('student.pay-custom-payment') }}" method="POST">
                @csrf
                <input type="hidden" name="custom_payment_id" value="{{ $payment->id }}">

                @if($isAlreadyPaid)
                <!-- Disabled Button - Already Paid -->
                <button type="button" disabled class="w-full bg-green-100 text-green-700 font-bold py-2.5 rounded-lg cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Already Paid
                </button>
                @else
                <!-- Active Button - Can Pay -->
                <button type="submit"
                    class="w-full btn-navy {{ $wallet->token_balance < $payment->token_amount ? 'opacity-50 cursor-not-allowed bg-gray-400' : '' }}"
                    {{ $wallet->token_balance < $payment->token_amount ? 'disabled' : '' }}>
                    {{ $wallet->token_balance < $payment->token_amount ? 'Insufficient Balance' : 'Pay Now' }}
                </button>
                @endif
            </form>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- ======================================================================= -->
<!-- SECTION 2: MAIN PAYMENT LAYOUT (TWO-WAY CALCULATOR) -->
<!-- ======================================================================= -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 fade-in">
    <!-- Left: General Payment Form -->
    <div class="lg:col-span-2">
        <div class="card-elegant p-8">
            <h3 class="text-2xl font-bold text-[#0a1a4a] mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                General Payment
            </h3>

            <form action="{{ route('student.pay') }}" method="POST" id="generalPaymentForm">
                @csrf

                <div class="mb-5">
                    <label class="label-elegant">Payment Type <span class="text-red-500">*</span></label>
                    <select name="payment_type" required class="input-elegant">
                        <option value="">Select payment type...</option>
                        <option value="Capital Build-up">Capital Build-up</option>
                        <option value="Membership">Membership</option>
                        <option value="Absent on Event">Absent on Event</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="mb-5">
                    <label class="label-elegant">Payment Description</label>
                    <input type="text" name="description" placeholder="e.g., ID replacement, extra uniform" class="input-elegant">
                </div>

                <!-- TWO-WAY CALCULATOR INPUTS -->
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <label class="label-elegant">Tokens <span class="text-red-500">*</span></label>
                        <input type="number" name="tokens_display" id="tokensInput" placeholder="0" min="1" step="1" required class="input-elegant">
                    </div>
                    <div>
                        <label class="label-elegant">Amount (₱) <span class="text-red-500">*</span></label>
                        <input type="number" name="amount" id="amountInput" placeholder="0.00" min="1" step="0.01" required class="input-elegant">
                    </div>
                </div>

                <button type="submit" class="btn-gold w-full py-3.5 text-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Confirm Payment
                </button>
            </form>
        </div>
    </div>

    <!-- Right: Sidebar Info -->
    <div class="space-y-6">
        <!-- How to Top Up Info -->

        <div class="card-elegant p-6 bg-gradient-to-br from-amber-50 to-orange-50 border-amber-200">
            <h4 class="font-bold text-[#0a1a4a] mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Your Balance
            </h4>
            <p class="text-4xl font-extrabold text-amber-600">{{ number_format($wallet->token_balance ?? 0, 0) }}</p>
            <p class="text-sm text-gray-600 mt-1">tokens available</p>
            <p class="text-xs text-gray-500 mt-2">₱{{ number_format(($wallet->token_balance ?? 0) * config('scps.token_rate', 5), 2) }}</p>
        </div>

        <div class="card-elegant p-6 bg-blue-50/50 border-blue-100">
            <h4 class="font-bold text-[#0a1a4a] mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                How to Top Up
            </h4>
            <ul class="space-y-3 text-sm text-gray-700">
                <li class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                    <span>Visit the Admin/Cashier office</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    <span>Pay in Cash for the desired amount</span>
                </li>
                <li class="flex items-start gap-3">
                    <span class="flex-shrink-0 w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                    <span>Admin will approve your request</span>
                </li>
            </ul>
            <div class="mt-4 pt-4 border-t border-blue-200">
                <p class="text-xs text-gray-500 font-semibold">Office Hours</p>
                <p class="text-sm text-[#0a1a4a] font-bold">Mon - Fri: 8:00 AM - 5:00 PM</p>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- ======================================================================= -->
<!-- PERFECT TWO-WAY JAVASCRIPT CALCULATOR -->
<!-- ======================================================================= -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tokensInput = document.getElementById('tokensInput');
        const amountInput = document.getElementById('amountInput');
        const tokenRate = 5; // 1 Token = ₱5

        if (tokensInput && amountInput) {
            // 1. When user types in Tokens -> Calculate Pesos
            tokensInput.addEventListener('input', function() {
                const tokens = parseFloat(this.value) || 0;
                if (tokens > 0) {
                    const amount = tokens * tokenRate;
                    amountInput.value = amount.toFixed(2);
                } else {
                    amountInput.value = '';
                }
            });

            // 2. When user types in Amount (₱) -> Calculate Tokens
            amountInput.addEventListener('input', function() {
                const amount = parseFloat(this.value) || 0;
                if (amount > 0) {
                    // Calculate tokens (round up to nearest whole token)
                    const tokens = Math.ceil(amount / tokenRate);
                    tokensInput.value = tokens;
                } else {
                    tokensInput.value = '';
                }
            });
        }
    });
</script>
@endpush