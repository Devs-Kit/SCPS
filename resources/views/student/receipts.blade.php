@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">My Receipts</h2>
        <p class="text-gray-300 text-sm mt-1">View, verify, and print your official payment receipts</p>
    </div>
</div>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-200 bg-[#0a1a4a] flex justify-between items-center">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Payment History & Receipts
        </h3>
        <span class="text-xs text-amber-400 font-semibold bg-amber-400/10 px-3 py-1 rounded-full border border-amber-400/20 flex items-center gap-1">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            Blockchain Secured
        </span>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($receipts as $receipt)
            <div class="border border-gray-200 rounded-xl p-6 hover:shadow-xl hover:border-amber-300 transition-all duration-300 bg-gradient-to-br from-white to-gray-50 relative overflow-hidden group">
                <!-- Decorative background element -->
                <div class="absolute top-0 right-0 w-24 h-24 bg-amber-400/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>

                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1 pr-2">
                            <h4 class="font-bold text-lg text-[#0a1a4a] line-clamp-1" title="{{ $receipt->event->title ?? $receipt->description }}">
                                {{ $receipt->event->title ?? $receipt->description ?? 'General Payment' }}
                            </h4>
                            <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $receipt->created_at->format('M d, Y h:i A') }}
                            </p>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1 shrink-0">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            PAID
                        </span>
                    </div>

                    <div class="space-y-3 mb-6 bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Transaction ID</span>
                            <span class="font-mono font-bold text-[#0a1a4a] text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $receipt->transaction_id }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Token</span>
                            <span class="font-bold text-amber-600">{{ number_format($receipt->tokens_amount, 0) }} TKN</span>
                        </div>
                        <div class="flex justify-between text-sm border-t border-gray-100 pt-2">
                            <span class="text-gray-700 font-semibold">Total Amount</span>
                            <span class="font-extrabold text-green-600 text-lg">₱{{ number_format($receipt->peso_amount, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('student.receipt', $receipt->id) }}" target="_blank" class="flex-1 bg-[#0a1a4a] hover:bg-[#142d7a] text-white font-bold py-2.5 rounded-lg transition flex items-center justify-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View Receipt
                        </a>
                        <button onclick="window.open('{{ route('student.receipts', $receipt->id) }}', '_blank'); setTimeout(() => window.print(), 500);" class="bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold p-2.5 rounded-lg transition shadow-md" title="Print Receipt">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-700">No receipts found</h3>
                <p class="text-gray-500 mt-1">Your payment receipts will appear here once you make a contribution.</p>
                <a href="{{ route('student.payment') }}" class="inline-block mt-4 text-amber-600 font-semibold hover:text-amber-700 border-b-2 border-amber-600 hover:border-amber-700">Make a Payment →</a>
            </div>
            @endforelse
        </div>
    </div>

    @if(isset($receipts) && $receipts->hasPages())
    <div class="p-6 border-t border-gray-200 bg-gray-50">
        {{ $receipts->links() }}
    </div>
    @endif
</div>
@endsection