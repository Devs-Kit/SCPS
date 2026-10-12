@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">{{ $sectionName }}</h2>
        <p class="text-gray-300 text-sm mt-1">{{ $event->title }} • Payment Status</p>
    </div>
    <a href="{{ route('admin.event-payments', $event->id) }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg transition flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Sections
    </a>
</div>
@endsection

@section('content')
<!-- Section Summary -->
<div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <p class="text-gray-500 text-xs uppercase font-semibold">Total Students</p>
            <p class="text-3xl font-extrabold text-[#0a1a4a] mt-1">{{ $students->count() }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-xs uppercase font-semibold">Paid</p>
            <p class="text-3xl font-extrabold text-green-600 mt-1">{{ $students->filter(fn($s) => $s->contributions->isNotEmpty())->count() }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-xs uppercase font-semibold">Unpaid</p>
            <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $students->filter(fn($s) => $s->contributions->isEmpty())->count() }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-xs uppercase font-semibold">Collection Rate</p>
            @php
            $paidCount = $students->filter(fn($s) => $s->contributions->isNotEmpty())->count();
            $rate = $students->count() > 0 ? ($paidCount / $students->count()) * 100 : 0;
            @endphp
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ number_format($rate, 1) }}%</p>
        </div>
    </div>
</div>

<!-- Students List -->
<div class="bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6 border-b border-gray-200 bg-[#0a1a4a]">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Student List - {{ $sectionName }}
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student Name</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student ID</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Payment Status</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Amount Paid</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Date Paid</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $index => $student)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold text-xs">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                            <div class="text-sm font-bold text-[#0a1a4a]">{{ $student->name }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-[#0a1a4a]">{{ $student->school_id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $student->email }}</td>
                    <td class="px-6 py-4">
                        @if($student->contributions->isNotEmpty())
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Paid
                        </span>
                        @else
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            Unpaid
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($student->contributions->isNotEmpty())
                        <span class="text-sm font-extrabold text-green-600">
                            ₱{{ number_format($student->contributions->first()->amount * config('scps.token_rate', 5), 2) }}
                        </span>
                        @else
                        <span class="text-sm text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        @if($student->contributions->isNotEmpty())
                        {{ $student->contributions->first()->created_at->format('M d, Y') }}
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <p class="text-lg font-semibold">No students found in this section</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection