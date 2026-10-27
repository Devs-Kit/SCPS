@extends('layouts.app')

@section('header')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Admin Dashboard</h2>
        <p class="text-gray-300 text-sm mt-1">Welcome back! Here's your system overview.</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.events-list') }}" class="btn-gold flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            View All Events
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="space-y-8 fade-in">

    <!-- Alerts -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm flex items-start gap-3">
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
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm flex items-start gap-3">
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
    <!-- STATS CARDS -->
    <!-- ======================================================================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Students -->
        <div class="card-elegant p-6 border-l-4 border-blue-500 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Total Students</p>
                    <p class="text-3xl font-extrabold text-[#991b1b] mt-2">{{ number_format($totalStudents, 0) }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tokens in Wallets -->
        <div class="card-elegant p-6 border-l-4 border-amber-500 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Tokens in Wallets</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ number_format($totalTokensInWallets, 0) }} <span class="text-sm text-gray-400">TKN</span></p>
                </div>
                <div class="w-14 h-14 bg-amber-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Events -->
        <div class="card-elegant p-6 border-l-4 border-green-500 hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Total Events</p>
                    <p class="text-3xl font-extrabold text-green-600 mt-2">{{ $events->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- EVENTS SECTION -->
    <!-- ======================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Create Event Form -->
        <div class="lg:col-span-1">
            <div class="card-elegant h-full">
                <div class="card-header-red">
                    <h3 class="text-lg font-bold flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create New Event
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.addEvent') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="label-elegant">Event Title</label>
                            <input type="text" name="title" required placeholder="e.g., Foundation Day 2024" class="input-elegant">
                        </div>
                        <div>
                            <label class="label-elegant">Description</label>
                            <textarea name="description" required rows="3" placeholder="Brief description of the event..." class="input-elegant resize-none"></textarea>
                        </div>
                        <div>
                            <label class="label-elegant">Event Date</label>
                            <input type="date" name="event_date" required class="input-elegant">
                        </div>
                        <div>
                            <label class="label-elegant">Tokens</label>
                            <!-- ✅ UPDATED: Min 1, Step 1, Required -->
                            <input type="number" name="target_tokens" placeholder="e.g., 5" min="1" step="1" required class="input-elegant">
                            <p class="text-xs text-gray-500 mt-1">Minimum 1 token. (1 Token = ₱{{ config('scps.token_rate', 5) }})</p>
                        </div>
                        <div>
                            <label class="label-elegant">Course</label>
                            <select name="course" class="input-elegant">
                                <option value="">All Courses (Visible to everyone)</option>
                                <option value="BSIT">BSIT</option>
                                <option value="BASS">BASS</option>
                                <option value="BAP">BAP</option>
                                <option value="BAEL">BAEL</option>
                                <option value="BSMATH">BSMATH</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Leave as "All Courses" to make this event visible to all students.</p>
                        </div>
                        <button type="submit" class="btn-gold w-full flex items-center justify-center gap-2 mt-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Create Event
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Events Overview Table -->
        <div class="lg:col-span-2">
            <div class="card-elegant h-full flex flex-col">
                <div class="card-header-red">
                    <h3 class="text-lg font-bold flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Events Overview
                    </h3>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="table-elegant">
                        <thead>
                            <tr>
                                <th class="px-6 py-4">Event Title</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4 text-center">Contributions</th>
                                <th class="px-6 py-4 text-center">Tokens</th>
                                <th class="px-6 py-4 text-right">Total Collected</th>
                                <th class="px-6 py-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $event)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#991b1b]">{{ $event->title }}</div>
                                    <div class="text-xs text-gray-500 line-clamp-1">{{ $event->description }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="badge-red">{{ $event->contributions_count }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="badge-gold">{{ number_format($event->target_tokens ?? 0, 0) }} TKN</span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-green-600">
                                    {{ number_format($event->contributions_sum_amount ?? 0, 0) }} TKN
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <button type="button" 
                                            class="edit-event-btn text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center gap-1 hover:underline"
                                            data-id="{{ $event->id }}"
                                            data-title="{{ $event->title }}"
                                            data-description="{{ $event->description }}"
                                            data-date="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d') }}"
                                            data-tokens="{{ $event->target_tokens }}"
                                            data-course="{{ $event->course ?? '' }}">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.deleteEvent', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700 font-semibold text-sm flex items-center gap-1 hover:underline">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="font-semibold">No events created yet.</p>
                                    <p class="text-sm mt-1">Use the form to create your first event.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- CUSTOM PAYMENTS SECTION -->
    <!-- ======================================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Create Custom Payment Form -->
        <div class="lg:col-span-1">
            <div class="card-elegant h-full">
                <div class="card-header-red">
                    <h3 class="text-lg font-bold flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Create Custom Payment
                    </h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.create-custom-payment') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="label-elegant">Payment Title</label>
                            <input type="text" name="title" required class="input-elegant" placeholder="e.g., Late Registration Fee">
                        </div>
                        <div>
                            <label class="label-elegant">Description</label>
                            <textarea name="description" rows="3" class="input-elegant resize-none" placeholder="Optional description"></textarea>
                        </div>
                        <div x-data="{ category: '' }">
                            <label class="label-elegant">Category</label>
                            <select name="category" x-model="category" required class="input-elegant">
                                <option value="">Select category...</option>
                                <option value="Capital Build-up">Capital Build-up</option>
                                <option value="Membership">Membership</option>
                                <option value="Absent on Event">Absent on Event</option>
                                <option value="ITS">ITS</option>
                                <option value="Library Fee">Library Fee</option>
                                <option value="Laboratory Fee">Laboratory Fee</option>
                                <option value="Miscellaneous Fee">Miscellaneous Fee</option>
                                <option value="Athletic Fee">Athletic Fee</option>
                                <option value="Cultural Fee">Cultural Fee</option>
                                <option value="Other">Other</option>
                            </select>
                            
                            <div x-show="category === 'Other'" x-transition class="mt-3" style="display: none;">
                                <label class="label-elegant">Specify Category</label>
                                <input type="text" name="custom_category" placeholder="e.g., Teacher's Month" class="input-elegant">
                                <p class="text-xs text-gray-500 mt-1">Please specify the custom category name.</p>
                            </div>
                        </div>
                        <div>
                            <label class="label-elegant">Amount (₱)</label>
                            <!-- ✅ UPDATED: Min 5, Step 5, Required -->
                            <input type="number" name="peso_amount" id="pesoAmount" required min="5" step="5" class="input-elegant" placeholder="e.g., 5, 10, 15">
                            <p class="text-xs text-gray-500 mt-1">Amount must be a multiple of 5. Minimum ₱5.00.</p>
                        </div>
                        <div>
                            <label class="label-elegant">Expiration Date</label>
                            <input type="date" name="expiration_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="input-elegant">
                        </div>
                        <button type="submit" class="btn-gold w-full flex items-center justify-center gap-2 mt-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Create Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Custom Payments List -->
        <div class="lg:col-span-2">
            <div class="card-elegant h-full flex flex-col">
                <div class="card-header-red">
                    <h3 class="text-lg font-bold flex items-center gap-2 relative z-10">
                        <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Active Custom Payments
                    </h3>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="table-elegant">
                        <thead>
                            <tr>
                                <th class="px-6 py-4">Title</th>
                                <th class="px-6 py-4">Category</th>
                                <th class="px-6 py-4 text-right">Amount</th>
                                <th class="px-6 py-4">Expires</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customPayments as $payment)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#991b1b]">{{ $payment->title }}</div>
                                    @if($payment->description)
                                    <div class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($payment->description, 30) }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $payment->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="font-bold text-green-600">₱{{ number_format($payment->peso_amount, 2) }}</div>
                                    <div class="text-xs text-amber-600">{{ $payment->token_amount }} TKN</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($payment->expiration_date)->format('M d, Y') }}</div>
                                    <div class="text-xs {{ $payment->isExpired() ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $payment->isExpired() ? 'Expired' : (int) $payment->remaining_days . ' days left' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $payment->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.delete-custom-payment', $payment->id) }}" method="POST" onsubmit="return confirm('Delete this payment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-semibold flex items-center justify-center gap-1 mx-auto">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    <p class="font-semibold">No custom payments created yet.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- EDIT EVENT MODAL -->
    <!-- ======================================================================= -->
    <div id="editEventModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 bg-[#991b1b] flex justify-between items-center rounded-t-2xl">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Event
                </h3>
                <button onclick="closeEditModal()" class="text-white hover:text-amber-400 transition">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <form action="" method="POST" id="editEventForm" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="label-elegant">Event Title</label>
                    <input type="text" name="title" id="edit_title" required class="input-elegant">
                </div>
                
                <div>
                    <label class="label-elegant">Description</label>
                    <textarea name="description" id="edit_description" required rows="3" class="input-elegant resize-none"></textarea>
                </div>
                
                <div>
                    <label class="label-elegant">Event Date</label>
                    <input type="date" name="event_date" id="edit_event_date" required class="input-elegant">
                </div>
                
                <div>
                    <label class="label-elegant">Tokens</label>
                    <input type="number" name="target_tokens" id="edit_target_tokens" min="1" step="1" required class="input-elegant">
                </div>
                
                <div>
                    <label class="label-elegant">Course</label>
                    <select name="course" id="edit_course" class="input-elegant">
                        <option value="">All Courses (Visible to everyone)</option>
                        <option value="BSIT">BSIT</option>
                        <option value="BASS">BASS</option>
                        <option value="BAP">BAP</option>
                        <option value="BAEL">BAEL</option>
                        <option value="BSMATH">BSMATH</option>
                    </select>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-semibold">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-[#991b1b] text-white rounded-lg hover:bg-[#7f1d1d] transition font-semibold shadow-md">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
// Dynamic token rate from config to ensure accuracy
const TOKEN_RATE = {{ config('scps.token_rate', 5) }};

// ✅ NEW: Real-time validation to block numbers not divisible by 5
document.getElementById('pesoAmount').addEventListener('input', function() {
    const peso = parseFloat(this.value);
    if (peso > 0 && peso % TOKEN_RATE !== 0) {
        this.setCustomValidity(`Amount must be a multiple of ${TOKEN_RATE} (e.g., 5, 10, 15)`);
    } else {
        this.setCustomValidity('');
    }
});

// =======================================================================
// EDIT EVENT MODAL LOGIC
// =======================================================================
document.querySelectorAll('.edit-event-btn').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('edit_title').value = this.dataset.title;
        document.getElementById('edit_description').value = this.dataset.description;
        document.getElementById('edit_event_date').value = this.dataset.date;
        document.getElementById('edit_target_tokens').value = this.dataset.tokens;
        document.getElementById('edit_course').value = this.dataset.course || '';
        
        document.getElementById('editEventForm').action = `/admin/event/${this.dataset.id}`;
        document.getElementById('editEventModal').classList.remove('hidden');
    });
});

function closeEditModal() {
    document.getElementById('editEventModal').classList.add('hidden');
}

document.getElementById('editEventModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>
@endsection