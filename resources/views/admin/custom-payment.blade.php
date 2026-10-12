@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/scps-custom.css') }}">

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Custom Payments</h2>
        <p class="text-gray-300 text-sm mt-1">Create and manage custom payment requests</p>
    </div>
</div>
@endsection

@section('content')
@if(session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
    <p class="font-bold">Success!</p>
    <p>{{ session('success') }}</p>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Create Custom Payment Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-[#0a1a4a] mb-4">Create Custom Payment</h3>
            <form action="{{ route('admin.create-custom-payment') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Payment Title</label>
                    <input type="text" name="title" required class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none" placeholder="e.g., Late Registration Fee">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none" placeholder="Optional description"></textarea>
                </div>
                <div>
    <label class="label-elegant">Category</label>
    <select name="category" id="categorySelect" required class="input-elegant" onchange="toggleCustomCategory()">
        <option value="">Select category...</option>
        <option value="Capital Build-up">Capital Build-up</option>
        <option value="Membership">Membership</option>
        <option value="Absent on Event">Absent on Event</option>
        <option value="Other">Other (Specify)</option>
    </select>
    
    <!-- Hidden input for custom category -->
    <input type="text" name="custom_category" id="customCategoryInput" class="input-elegant mt-2" placeholder="Please specify the category" style="display: none;">
    @error('custom_category')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Amount (₱)</label>
                    <input type="number" name="peso_amount" id="pesoAmount" required min="5" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none" placeholder="0.00">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Expiration Date</label>
                    <input type="date" name="expiration_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                </div>
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold text-amber-800">Tokens Required:</span>
                        <span class="text-lg font-bold text-amber-600" id="tokenPreview">0 TKN</span>
                    </div>
                </div>
                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-[#0a1a4a] font-bold py-2 rounded-lg transition">
                    Create Payment
                </button>
            </form>
        </div>
    </div>

    <!-- Custom Payments List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-[#0a1a4a] mb-4">Active Custom Payments</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Expires</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-gray-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($customPayments as $payment)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#0a1a4a]">{{ $payment->title }}</div>
                                @if($payment->description)
                                <div class="text-xs text-gray-500">{{ Str::limit($payment->description, 30) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $payment->category }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-green-600">₱{{ number_format($payment->peso_amount, 2) }}</div>
                                <div class="text-xs text-amber-600">{{ $payment->token_amount }} TKN</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($payment->expiration_date)->format('M d, Y') }}</div>
                                <div class="text-xs {{ $payment->isExpired() ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $payment->isExpired() ? 'Expired' : $payment->remaining_days . ' days left' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $payment->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $payment->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.delete-custom-payment', $payment->id) }}" method="POST" onsubmit="return confirm('Delete this payment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                No custom payments created yet.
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
    const TOKEN_RATE = {
        {
            config('scps.token_rate', 5)
        }
    };

    document.getElementById('pesoAmount').addEventListener('input', function() {
        const peso = parseFloat(this.value) || 0;
        const tokens = Math.ceil(peso / TOKEN_RATE);
        document.getElementById('tokenPreview').textContent = tokens + ' TKN';
    });

    function toggleCustomCategory() {
    const categorySelect = document.getElementById('categorySelect');
    const customCategoryInput = document.getElementById('customCategoryInput');
    
    if (categorySelect.value === 'Other') {
        customCategoryInput.style.display = 'block';
        customCategoryInput.required = true;
    } else {
        customCategoryInput.style.display = 'none';
        customCategoryInput.required = false;
        customCategoryInput.value = '';
    }
}
</script>
@endsection