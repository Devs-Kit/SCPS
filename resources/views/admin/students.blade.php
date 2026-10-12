@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-extrabold text-white">Student Management</h2>
        <p class="text-gray-300 text-sm mt-1">Manage all registered students and track payments</p>
    </div>
    <div class="bg-white/10 backdrop-blur rounded-xl px-6 py-3 border border-white/20">
        <p class="text-gray-300 text-xs">Total Students</p>
        <p class="text-3xl font-extrabold text-amber-400">{{ $totalStudents }}</p>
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

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- ======================================================================= -->
    <!-- LEFT COLUMN: Students Table -->
    <!-- ======================================================================= -->
    <div class="lg:col-span-3">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-[#0a1a4a] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    All Students
                    @if(request('course'))
                    <span class="bg-amber-400 text-[#0a1a4a] text-xs font-bold px-2 py-1 rounded ml-2">{{ request('course') }}</span>
                    @endif
                </h3>

                <div class="flex gap-2 w-full sm:w-auto">
                    <!-- Course Filter Dropdown -->
                    <form method="GET" action="{{ route('admin.students') }}" class="flex gap-2 w-full sm:w-auto">
                        <select name="course" onchange="this.form.submit()" class="px-4 py-2 rounded-lg text-sm border border-white/20 bg-white/10 text-white focus:outline-none focus:border-amber-400 cursor-pointer">
                            <option value="" class="text-gray-900">All Courses</option>
                            @foreach($courseCounts as $item)
                            <option value="{{ $item->course }}" class="text-gray-900" {{ request('course') == $item->course ? 'selected' : '' }}>
                                {{ $item->course }}
                            </option>
                            @endforeach
                        </select>
                        @if(request('course'))
                        <a href="{{ route('admin.students') }}" class="px-3 py-2 rounded-lg text-sm bg-red-500/20 text-red-200 hover:bg-red-500/40 border border-red-500/30 transition flex items-center justify-center" title="Clear Filter">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                        @endif
                    </form>

                    <!-- Search Input -->
                    <input type="text" id="searchStudent" placeholder="Search..." class="px-4 py-2 rounded-lg text-sm border border-white/20 bg-white/10 text-white placeholder-gray-300 focus:outline-none focus:border-amber-400 w-full sm:w-48">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="studentsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Course</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Section</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Student ID</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tokens</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Payment Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition student-row">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-[#0a1a4a]">{{ $student->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $student->course ?? 'No Course' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $student->section ?? 'No Section' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-[#0a1a4a]">{{ $student->school_id }}</td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-extrabold text-amber-600">{{ number_format($student->wallet->token_balance ?? 0, 0) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($student->transactions->count() > 0)
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 flex items-center gap-1 w-fit">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Paid ({{ $student->transactions->count() }})
                                </span>
                                @else
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 flex items-center gap-1 w-fit">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    Unpaid
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.tokens') }}" class="text-amber-600 hover:text-amber-700 font-bold text-sm flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                        </svg>
                                        Manage
                                    </a>
                                    
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 font-bold text-sm flex items-center gap-1 hover:underline transition">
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
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <p class="text-lg font-semibold">No students found.</p>
                                @if(request('course'))
                                <p class="text-sm mt-1">Try clearing the course filter.</p>
                                @else
                                <p class="text-sm mt-1">No students have registered yet.</p>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 border-t border-gray-200">
                {{ $students->links() }}
            </div>
        </div>
    </div>

    <!-- ======================================================================= -->
    <!-- RIGHT COLUMN: Sidebar -->
    <!-- ======================================================================= -->
    <div class="lg:col-span-1 space-y-6">

        <!-- Course Overview List -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-lg font-bold text-[#0a1a4a] mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Course Overview
            </h3>
            <div class="space-y-2 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                @forelse($courseCounts as $item)
                <button onclick="openCourseModal('{{ $item->course }}')" class="w-full flex justify-between items-center p-3 bg-gray-50 hover:bg-amber-50 border border-gray-200 hover:border-amber-300 rounded-lg transition group cursor-pointer">
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-[#0a1a4a] truncate">{{ $item->course }}</span>
                    <span class="bg-[#0a1a4a] text-white text-xs font-bold px-2.5 py-1 rounded-full shrink-0 ml-2">{{ $item->total }}</span>
                </button>
                @empty
                <p class="text-sm text-gray-500 text-center py-4">No courses found.</p>
                @endforelse
            </div>
            @if(request('course'))
            <a href="{{ route('admin.students') }}" class="mt-4 block w-full text-center text-sm text-amber-600 hover:text-amber-700 font-semibold border-t border-gray-200 pt-3">
                View All Students →
            </a>
            @endif
        </div>

        <!-- Add Student Form -->
        <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-6">
            <h3 class="text-xl font-bold text-[#0a1a4a] mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Add New Student
            </h3>
            <form action="{{ route('register') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Student ID</label>
                    <input type="text" name="school_id" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none" placeholder="STU-2024-XXX">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Course</label>
                        <select name="course" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                            <option value="">Select Course</option>
                            <option value="BSIT">BSIT</option>
                            <option value="BASS">BASS</option>
                            <option value="BAP">BAP</option>
                            <option value="BAEL">BAEL</option>
                            <option value="BSMATH">BSMATH</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Section</label>
                        <select name="section" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                            <option value="">Select Section</option>
                            <option value="1A">1A</option>
                            <option value="1B">1B</option>
                            <option value="1C">1C</option>
                            <option value="1D">1D</option>
                            <option value="2A">2A</option>
                            <option value="2B">2B</option>
                            <option value="2C">2C</option>
                            <option value="2D">2D</option>
                            <option value="3A">3A</option>
                            <option value="3B">3B</option>
                            <option value="3C">3C</option>
                            <option value="3D">3D</option>
                            <option value="4A">4A</option>
                            <option value="4B">4B</option>
                            <option value="4C">4C</option>
                            <option value="4D">4D</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Temporary Password</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 outline-none">
                    <input type="hidden" name="password_confirmation" value="{{ old('password') }}">
                </div>
                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add Student
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Course Modal -->
<div id="courseModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-[#0a1a4a] flex justify-between items-center">
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span id="modalCourseTitle">Course Students</span>
            </h3>
            <button onclick="closeCourseModal()" class="text-white hover:text-amber-400 transition">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[70vh]">
            <div id="modalContent" class="space-y-4">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchStudent').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('.student-row').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    function openCourseModal(course) {
        const modal = document.getElementById('courseModal');
        const modalTitle = document.getElementById('modalCourseTitle');
        const modalContent = document.getElementById('modalContent');
        
        modalTitle.textContent = course + ' - Students';
        modal.classList.remove('hidden');
        
        // Fetch students for this course
        fetch(`/admin/students/course/${course}`)
            .then(response => response.json())
            .then(data => {
                if (data.students.length === 0) {
                    modalContent.innerHTML = '<p class="text-center text-gray-500 py-8">No students enrolled in this course.</p>';
                    return;
                }
                
                let html = '';
                data.students.forEach(student => {
                    const isPaid = student.transactions_count > 0;
                    const statusClass = isPaid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                    const statusText = isPaid ? `Paid (${student.transactions_count})` : 'Unpaid';
                    const statusIcon = isPaid ? 
                        '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>' :
                        '<svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>';
                    
                    html += `
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold text-sm">
                                    ${student.name.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <div class="font-semibold text-[#0a1a4a]">${student.name}</div>
                                    <div class="text-xs text-gray-500">${student.email}</div>
                                    <div class="text-xs text-gray-500">ID: ${student.school_id} | Section: ${student.section}</div>
                                </div>
                            </div>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${statusClass} flex items-center gap-1">
                                ${statusIcon}
                                ${statusText}
                            </span>
                        </div>
                    `;
                });
                
                modalContent.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                modalContent.innerHTML = '<p class="text-center text-red-500 py-8">Error loading students.</p>';
            });
    }

    function closeCourseModal() {
        document.getElementById('courseModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('courseModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCourseModal();
        }
    });
</script>
@endsection