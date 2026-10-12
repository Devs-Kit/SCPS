<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Contribution;
use App\Models\Transaction;
use App\Models\TopUpRequest;
use App\Models\CustomPayment;
use App\Models\BlockchainLedger;
use App\Services\BlockchainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    // ========================================================================
    // 1. DASHBOARD
    // ========================================================================
    public function dashboard()
    {
        $customPayments = CustomPayment::orderBy('created_at', 'desc')->get();
        
        // ✅ UPDATED: Sorted by created_at DESC (newest first) for easier admin viewing
        $events = Event::withCount('contributions')
            ->withSum('contributions', 'amount')
            ->orderBy('created_at', 'desc')
            ->get();
            
        $totalStudents = User::where('role', 'student')->count();
        $totalTokensInWallets = Wallet::sum('token_balance');

        return view('admin.dashboard', compact(
            'events',
            'totalStudents',
            'totalTokensInWallets',
            'customPayments'
        ));
    }

    // ========================================================================
    // 2. TOKEN MANAGEMENT
    // ========================================================================
    public function tokens()
    {
        $wallets = Wallet::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', 'student');
            })
            ->orderBy('token_balance', 'desc')
            ->paginate(15);

        $totalTokens = Wallet::whereHas('user', function ($query) {
            $query->where('role', 'student');
        })->sum('token_balance');

        $pendingRequests = TopUpRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.tokens', compact('wallets', 'totalTokens', 'pendingRequests'));
    }

    // ========================================================================
    // 3. STUDENTS MANAGEMENT (✅ UPDATED TO USE COURSE)
    // ========================================================================
    public function students(Request $request)
    {
        $query = User::where('role', 'student')
            ->with(['wallet', 'transactions' => function ($q) {
                $q->where('type', 'payment')
                    ->where('status', 'completed')
                    ->whereYear('created_at', now()->year);
            }]);

        // Filter by Course if selected
        if ($request->filled('course')) {
            $query->where('course', $request->course);
        }

        $students = $query->orderBy('course')->orderBy('name')->paginate(20);

        // Get all unique courses for the dropdown
        $courses = User::where('role', 'student')
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->distinct()
            ->pluck('course')
            ->sort()
            ->values();

        // Get course counts for the overview sidebar
        $courseCounts = User::where('role', 'student')
            ->whereNotNull('course')
            ->where('course', '!=', '')
            ->select('course', DB::raw('count(*) as total'))
            ->groupBy('course')
            ->orderBy('course')
            ->get();

        $totalStudents = User::where('role', 'student')->count();

        return view('admin.students', compact(
            'students',
            'totalStudents',
            'courses',
            'courseCounts'
        ));
    }

    // ========================================================================
    // 4. TRANSACTIONS
    // ========================================================================
    public function transactions(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort(403, 'Admins only');
        }

        $query = Transaction::with(['user', 'event', 'customPayment']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        $totalTransactions = $transactions->total();
        $totalPayments = Transaction::where('type', 'payment')->sum('peso_amount');
        $totalVolume = Transaction::sum('peso_amount');

        return view('admin.transactions', compact(
            'transactions',
            'totalTransactions',
            'totalVolume',
            'totalPayments'
        ));
    }

    // ========================================================================
    // 5. REPORTS
    // ========================================================================
    public function reports()
    {
        $totalTokens = Wallet::sum('token_balance');
        $totalStudents = User::where('role', 'student')->count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::where('type', 'payment')->sum('peso_amount');

        $paymentByEvent = Transaction::select('event_id', DB::raw('SUM(peso_amount) as total'))
            ->whereNotNull('event_id')
            ->with('event')
            ->groupBy('event_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $tokenDistribution = [
            '0-100' => Wallet::whereBetween('token_balance', [0, 100])->count(),
            '101-500' => Wallet::whereBetween('token_balance', [101, 500])->count(),
            '501-1000' => Wallet::whereBetween('token_balance', [501, 1000])->count(),
            '1000+' => Wallet::where('token_balance', '>', 1000)->count(),
        ];

        $monthlyGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = User::where('role', 'student')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $monthlyGrowth[] = [
                'month' => $month->format('M Y'),
                'count' => $count
            ];
        }

        return view('admin.reports', compact(
            'totalTokens',
            'totalStudents',
            'totalTransactions',
            'totalRevenue',
            'paymentByEvent',
            'tokenDistribution',
            'monthlyGrowth'
        ));
    }

    // ========================================================================
    // 6. ADD TOKENS
    // ========================================================================
    public function addTokens(Request $request)
    {
        $request->validate([
            'school_id' => 'required|exists:users,school_id',
            'amount' => 'required|numeric|min:1'
        ]);

        $student = User::where('school_id', $request->school_id)->first();

        if (!$student || $student->role !== 'student') {
            return back()->with('error', 'Cannot add tokens to non-student accounts.');
        }

        $tokensToAdd = $request->amount / config('scps.token_rate', 5);

        DB::beginTransaction();
        try {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $student->id],
                ['token_balance' => 0]
            );
            $wallet->increment('token_balance', $tokensToAdd);

            Transaction::create([
                'user_id' => $student->id,
                'type' => 'top_up',
                'tokens_amount' => $tokensToAdd,
                'peso_amount' => $request->amount,
                'description' => "Cash top-up converted to tokens",
                'status' => 'completed',
            ]);

            DB::commit();
            return back()->with('success', "Successfully added {$tokensToAdd} tokens to {$student->name}");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // 7. TOP-UP REQUESTS MANAGEMENT
    // ========================================================================
    public function topUpRequests(Request $request)
    {
        $query = TopUpRequest::with(['user', 'approvedBy'])->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(15);
        $pendingCount = TopUpRequest::where('status', 'pending')->count();
        $totalPendingAmount = TopUpRequest::where('status', 'pending')->sum('peso_amount');

        return view('admin.topup-requests', compact(
            'requests',
            'pendingCount',
            'totalPendingAmount'
        ));
    }

    public function approveTopUpRequest($id)
    {
        $topUpRequest = TopUpRequest::findOrFail($id);

        if ($topUpRequest->status !== 'pending') {
            return back()->with('error', 'Request already processed.');
        }

        DB::beginTransaction();
        try {
            $student = $topUpRequest->user;
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $student->id],
                ['token_balance' => 0]
            );

            $wallet->increment('token_balance', $topUpRequest->tokens_requested);

            $topUpRequest->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'admin_notes' => 'Approved and tokens added',
            ]);

            Transaction::create([
                'user_id' => $student->id,
                'type' => 'top_up',
                'tokens_amount' => $topUpRequest->tokens_requested,
                'peso_amount' => $topUpRequest->peso_amount,
                'description' => "Approved top-up request #{$topUpRequest->id}",
                'status' => 'completed',
            ]);

            DB::commit();
            return back()->with('success', "Top-up request approved! Added {$topUpRequest->tokens_requested} tokens to {$student->name}");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Approval failed: ' . $e->getMessage());
        }
    }

    public function rejectTopUpRequest(Request $request, $id)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:255']);

        $topUpRequest = TopUpRequest::findOrFail($id);

        if ($topUpRequest->status !== 'pending') {
            return back()->with('error', 'Request already processed.');
        }

        $topUpRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes ?? 'Rejected by admin',
        ]);

        return back()->with('success', 'Top-up request rejected.');
    }

    // ========================================================================
    // 8. EVENTS MANAGEMENT
    // ========================================================================

    /**
     * List all events
     */
    public function eventsList()
    {
        $events = Event::withCount('contributions')
            ->withSum('contributions', 'amount')
            ->orderBy('event_date', 'desc')
            ->get();

        return view('admin.events-list', compact('events'));
    }

    /**
     * Create a new event
     */
    public function addEvent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'target_tokens' => 'nullable|numeric|min:0',
            'course' => 'nullable|string|max:50',
        ]);

        // Auto-determine status based on event date
        $status = $this->getEventStatus($request->event_date);

        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'target_tokens' => $request->target_tokens ?? 0,
            'status' => $status,
            'course' => $request->course,
        ]);

        return back()->with('success', 'Event created successfully!');
    }

    /**
     * ✅ NEW: Update an existing event (For the Edit Modal)
     */
    public function updateEvent(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'target_tokens' => 'nullable|numeric|min:0',
            'course' => 'nullable|string|max:50',
        ]);

        $event = Event::findOrFail($id);
        
        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'target_tokens' => $request->target_tokens ?? 0,
            'course' => $request->course,
            'status' => $this->getEventStatus($request->event_date), // Auto-update status based on new date
        ]);

        return back()->with('success', 'Event updated successfully!');
    }

    /**
     * View event payments by section
     */
    public function eventPayments($eventId)
    {
        $event = Event::findOrFail($eventId);

        $students = User::where('role', 'student')
            ->select('id', 'name', 'school_id', 'section', 'course')
            ->with(['contributions' => function ($q) use ($eventId) {
                $q->where('event_id', $eventId);
            }])
            ->orderBy('course')
            ->orderBy('section')
            ->orderBy('name')
            ->get();

        $sections = $students->groupBy('section')->map(function ($group) {
            $paidStudents = $group->filter(fn($u) => $u->contributions->isNotEmpty());
            return [
                'total' => $group->count(),
                'paid' => $paidStudents->count(),
                'unpaid' => $group->count() - $paidStudents->count(),
                'students' => $group
            ];
        });

        return view('admin.event-payments', compact('event', 'sections'));
    }

    // ========================================================================
    // 9. CUSTOM PAYMENTS
    // ========================================================================

    /**
     * Show custom payments page
     */
    public function customPaymentsPage()
    {
        $customPayments = CustomPayment::orderBy('created_at', 'desc')->get();
        return view('admin.custom-payments', compact('customPayments'));
    }

    /**
     * Create custom payment
     */
    public function createCustomPayment(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:Capital Build-up,Membership,Absent on Event,Jersey Fee,ITS,Library Fee,Laboratory Fee,Miscellaneous Fee,Athletic Fee,Cultural Fee,Other',
            'custom_category' => 'required_if:category,Other|string|max:255',
            'peso_amount' => 'required|numeric|min:5',
            'expiration_date' => 'required|date|after:today',
        ]);

        $tokenRate = config('scps.token_rate', 5);
        $tokenAmount = ceil($request->peso_amount / $tokenRate);
        
        $finalCategory = $request->category === 'Other' ? $request->custom_category : $request->category;

        CustomPayment::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $finalCategory,
            'peso_amount' => $request->peso_amount,
            'token_amount' => $tokenAmount,
            'expiration_date' => $request->expiration_date,
            'status' => 'active',
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Custom payment created successfully!');
    }

    /**
     * Delete custom payment
     */
    public function deleteCustomPayment($id)
    {
        $payment = CustomPayment::findOrFail($id);
        $payment->delete();

        return back()->with('success', 'Custom payment deleted successfully!');
    }

    // ========================================================================
    // 10. BLOCKCHAIN
    // ========================================================================

    public function blockchainLedger()
    {
        $blocks = BlockchainLedger::orderBy('block_index', 'desc')->paginate(50);
        return view('admin.blockchain', compact('blocks'));
    }

    public function verifyBlockchain(BlockchainService $blockchain)
    {
        $isValid = $blockchain->verifyChain();

        if ($isValid) {
            return back()->with('success', 'Blockchain verification successful! All blocks are valid.');
        } else {
            return back()->with('error', 'Blockchain verification failed! Some blocks may have been tampered with.');
        }
    }

    // ========================================================================
    // HELPER METHODS
    // ========================================================================

    /**
     * Automatically determine event status based on date
     */
    private function getEventStatus($eventDate)
    {
        $today = now()->format('Y-m-d');
        $eventDateFormatted = Carbon::parse($eventDate)->format('Y-m-d');
        
        if ($eventDateFormatted < $today) {
            return 'completed';
        } elseif ($eventDateFormatted === $today) {
            return 'ongoing';
        } else {
            return 'upcoming';
        }
    }

    /**
     * Update all event statuses (for scheduler)
     */
    public function updateEventStatuses()
    {
        $events = Event::all();
        $updated = 0;

        foreach ($events as $event) {
            $newStatus = $this->getEventStatus($event->event_date);
            
            if ($event->status !== $newStatus) {
                $event->status = $newStatus;
                $event->save();
                $updated++;
            }
        }

        return response()->json([
            'message' => "Updated {$updated} event(s)",
            'updated' => $updated
        ]);
    }

    /**
     * Delete an event
     */
    public function deleteEvent($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return back()->with('success', 'Event deleted successfully!');
    }

    /**
     * Delete a student
     */
    public function destroyStudent($id)
    {
        $student = User::findOrFail($id);
        
        // Safety check: Prevent deleting admins or yourself
        if ($student->role === 'admin' || $student->id === Auth::id()) {
            return back()->with('error', 'You cannot delete this user.');
        }

        $student->delete();
        
        return back()->with('success', 'Student deleted successfully!');
    }
    
    /**
     * Get students by course for modal (AJAX)
     */
    public function getStudentsByCourse($course)
    {
        $students = User::where('role', 'student')
            ->where('course', $course)
            ->with(['wallet', 'transactions' => function ($q) {
                $q->where('type', 'payment')
                    ->where('status', 'completed')
                    ->whereYear('created_at', now()->year);
            }])
            ->withCount(['transactions' => function ($q) {
                $q->where('type', 'payment')
                    ->where('status', 'completed')
                    ->whereYear('created_at', now()->year);
            }])
            ->orderBy('section')
            ->orderBy('name')
            ->get()
            ->map(function ($student) {
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'email' => $student->email,
                    'school_id' => $student->school_id,
                    'section' => $student->section,
                    'transactions_count' => $student->transactions_count,
                ];
            });

        return response()->json([
            'course' => $course,
            'students' => $students
        ]);
    }
}