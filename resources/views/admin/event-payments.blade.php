@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Event Payment Tracker</h2>
        <p class="text-gray-300 text-sm mt-1">{{ $event->title }} - {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
        ← Back to Dashboard
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    @foreach($sections as $sectionName => $data)
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <!-- Section Header -->
        <div class="p-4 bg-[#0a1a4a] flex justify-between items-center cursor-pointer" onclick="toggleSection('section-{{ str_replace(' ', '-', $sectionName) }}')">
            <h3 class="text-lg font-bold text-white flex items-center gap-3">
                <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                {{ $sectionName ?? 'No Section Assigned' }}
            </h3>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-green-400 font-bold">{{ $data['paid'] }} Paid</span>
                <span class="text-red-400 font-bold">{{ $data['unpaid'] }} Unpaid</span>
                <span class="text-gray-300">Total: {{ $data['total'] }}</span>
                <svg class="w-5 h-5 text-white transform transition-transform" id="icon-{{ str_replace(' ', '-', $sectionName) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <!-- Section Student List (Collapsible) -->
        <div id="section-{{ str_replace(' ', '-', $sectionName) }}" class="hidden border-t border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student Name</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student ID</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount Paid</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($data['students'] as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-sm font-semibold text-gray-900">{{ $student->name }}</td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $student->school_id }}</td>
                        <td class="px-6 py-3">
                            @if($student->contributions->isNotEmpty())
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                ✓ Paid
                            </span>
                            @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                ✗ Unpaid
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-sm font-bold text-amber-600">
                            @if($student->contributions->isNotEmpty())
                            ₱{{ number_format($student->contributions->first()->amount * config('scps.token_rate', 5), 2) }}
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>

<script>
    function toggleSection(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id.split('section-')[1]);
        el.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection