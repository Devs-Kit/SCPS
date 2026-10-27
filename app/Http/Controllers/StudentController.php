<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Wallet;
use App\Models\Contribution;
use App\Models\Transaction;
use App\Models\TopUpRequest;
use App\Models\CustomPayment;
use App\Services\BlockchainService;
use App\Mail\PaymentReceiptMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentController extends Controller
{
    // ========================================================================
    // 1. DASHBOARD
    // ========================================================================
    public function dashboard()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        // Get IDs of already paid items to filter them out
        $paidCustomPaymentIds = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereNotNull('custom_payment_id')
            ->pluck('custom_payment_id')
            ->toArray();

        $paidEventIds = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereNotNull('event_id')
            ->pluck('event_id')
            ->toArray();


$totalContributed = \App\Models\Transaction::where('user_id', $user->id)
    ->where('type', 'payment')
    ->where('status', 'completed')
    ->sum('peso_amount');

        $completedPayments = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $unpaidPayments = Transaction::where('user_id', $user->id)
            ->where('status', '!=', 'completed')
            ->count();

        // Get ALL upcoming/ongoing events for this student's course
        $allUpcomingEvents = Event::whereIn('status', ['upcoming', 'ongoing'])
            ->whereDate('event_date', '>=', now())
            ->where(function ($query) use ($user) {
                $query->whereNull('course')
                      ->orWhere('course', $user->course);
            })
            ->withCount('contributions')
            ->orderBy('event_date', 'asc')
            ->get();

        // ✅ Filter to ONLY show events the student HAS NOT paid for yet
        $upcomingEvents = $allUpcomingEvents->filter(function ($event) use ($paidEventIds) {
            return !in_array($event->id, $paidEventIds);
        });

        // ✅ Count of unpaid events for the stats card
        $upcomingEventsCount = $upcomingEvents->count();

        $recentTransactions = Transaction::with(['event', 'customPayment'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $customPayments = CustomPayment::where('status', 'active')
            ->where('expiration_date', '>=', now()->toDateString())
            ->orderBy('expiration_date', 'asc')
            ->get();

        return view('student.dashboard', compact(
            'wallet',
            'totalContributed',
            'upcomingEvents',
            'upcomingEventsCount', // ✅ Passed to view for the stats card
            'recentTransactions',
            'completedPayments',
            'unpaidPayments',
            'paidEventIds',
            'paidCustomPaymentIds',
            'customPayments'
        ));
    }

    // ========================================================================
    // 2. PAYMENT PAGE
    // ========================================================================
    public function payment()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        $customPayments = CustomPayment::where('status', 'active')
            ->where('expiration_date', '>=', now()->toDateString())
            ->orderBy('expiration_date', 'asc')
            ->get();

        $paidCustomPaymentIds = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->whereNotNull('custom_payment_id')
            ->pluck('custom_payment_id')
            ->toArray();

        return view('student.payment', compact(
            'wallet', 
            'customPayments', 
            'paidCustomPaymentIds'
        ));
    }

    // ========================================================================
    // 3. PROCESS CUSTOM PAYMENT
    // ========================================================================
    public function payCustomPayment(Request $request, BlockchainService $blockchain)
    {
        $request->validate(['custom_payment_id' => 'required|exists:custom_payments,id']);

        $user = Auth::user();
        $wallet = Wallet::where('user_id', $user->id)->first();
        $customPayment = CustomPayment::findOrFail($request->custom_payment_id);

        if (!$customPayment->isActive()) {
            return back()->with('error', 'This payment has expired or is no longer available.');
        }

        if (!$wallet || $wallet->token_balance < $customPayment->token_amount) {
            return back()->with('error', 'Insufficient Token Balance! You need ' . $customPayment->token_amount . ' tokens.');
        }

        DB::beginTransaction();
        try {
            $wallet->decrement('token_balance', $customPayment->token_amount);

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'payment',
                'payment_category' => $customPayment->category,
                'tokens_amount' => $customPayment->token_amount,
                'peso_amount' => $customPayment->peso_amount,
                'custom_payment_id' => $customPayment->id,
                'description' => "Payment for: {$customPayment->title}",
                'status' => 'completed',
            ]);

            $block = $blockchain->createBlock(
                payload: [
                    'user_id' => $user->id,
                    'custom_payment_id' => $customPayment->id,
                    'title' => $customPayment->title,
                    'category' => $customPayment->category,
                    'amount_pesos' => $customPayment->peso_amount,
                    'tokens_used' => $customPayment->token_amount,
                    'type' => 'custom_payment'
                ],
                transactionId: $transaction->id,
                topUpRequestId: null,
                walletId: $wallet->id
            );

            $transaction->update(['blockchain_hash' => $block->hash]);
            DB::commit();

            Mail::to($user->email)->send(new PaymentReceiptMail($transaction));

            return back()->with('success', "Payment for '{$customPayment->title}' successful! Used {$customPayment->token_amount} tokens.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // 4. PROCESS EVENT CONTRIBUTION
    // ========================================================================
    public function contribute(Request $request, BlockchainService $blockchain)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = Auth::user();
        $event = Event::findOrFail($request->event_id);
        $pesoPerToken = config('scps.token_rate', 5);

        $alreadyPaid = Transaction::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('status', 'completed')
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', 'You have already paid for this event.');
        }

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        if ($wallet->token_balance < $request->amount) {
            return back()->with('error', 'Insufficient Token Balance!');
        }

        DB::beginTransaction();
        try {
            // A. Deduct tokens
            $wallet->decrement('token_balance', $request->amount);

            // B. Create Contribution record
            $contribution = Contribution::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'amount' => $request->amount,
                'blockchain_hash' => 'pending'
            ]);

            // C. Create Transaction Record
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'payment',
                'tokens_amount' => $request->amount,
                'peso_amount' => $request->amount * $pesoPerToken,
                'event_id' => $event->id,
                'description' => "Payment for: {$event->title}",
                'status' => 'completed',
            ]);

            // D. Secure on Blockchain
            $block = $blockchain->createBlock(
                payload: [
                    'user_id' => $user->id,
                    'event_id' => $event->id,
                    'amount' => $request->amount,
                    'type' => 'payment',
                    'tokens_amount' => $request->amount,
                    'peso_amount' => $request->amount * $pesoPerToken
                ],
                transactionId: $transaction->id,
                walletId: $wallet->id
            );

            // E. Update records with final Blockchain Hash
            $transaction->update(['blockchain_hash' => $block->hash]);
            $contribution->update(['blockchain_hash' => $block->hash]);

            DB::commit();

            // F. Send Email Receipt (AFTER commit to ensure it only sends on success)
            Mail::to($user->email)->send(new PaymentReceiptMail($transaction));

            return back()->with('success', "Payment successful! Transaction ID: {$transaction->transaction_id}. Secured on blockchain.");
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // 5. PROCESS GENERAL PAYMENT
    // ========================================================================
    public function pay(Request $request, BlockchainService $blockchain)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_type' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);
        $pesoPerToken = config('scps.token_rate', 5);
        $tokensNeeded = ceil($request->amount / $pesoPerToken);

        if ($wallet->token_balance < $tokensNeeded) {
            return back()->with('error', 'Insufficient Token Balance! You need ' . $tokensNeeded . ' tokens.');
        }

        DB::beginTransaction();
        try {
            $wallet->decrement('token_balance', $tokensNeeded);

            $contribution = Contribution::create([
                'user_id' => $user->id,
                'event_id' => null,
                'amount' => $tokensNeeded,
                'blockchain_hash' => 'pending'
            ]);

            // ✅ ADDED: Create Transaction record for consistency
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'type' => 'payment',
                'payment_category' => $request->payment_type,
                'tokens_amount' => $tokensNeeded,
                'peso_amount' => $request->amount,
                'description' => $request->description ?: "General Payment: {$request->payment_type}",
                'status' => 'completed',
            ]);

            $block = $blockchain->createBlock(
                payload: [
                    'user_id' => $user->id,
                    'payment_type' => $request->payment_type,
                    'description' => $request->description,
                    'amount_pesos' => $request->amount,
                    'tokens_used' => $tokensNeeded,
                    'type' => 'general_payment'
                ],
                transactionId: $transaction->id,
                walletId: $wallet->id
            );

            $contribution->update(['blockchain_hash' => $block->hash]);
            $transaction->update(['blockchain_hash' => $block->hash]);

            DB::commit();

            return back()->with('success', 'Payment of ₱' . number_format($request->amount, 2) . ' successful! Used ' . $tokensNeeded . ' tokens.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed: ' . $e->getMessage());
        }
    }

    // ========================================================================
    // 6. TRANSACTIONS & HISTORY
    // ========================================================================
    public function transactions(Request $request)
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        $query = Transaction::where('user_id', $user->id)->with(['event', 'customPayment']);

        if ($request->filled('from')) $query->whereDate('created_at', '>=', $request->from);
        if ($request->filled('to')) $query->whereDate('created_at', '<=', $request->to);

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('student.transactions', compact('wallet', 'transactions'));
    }

    public function receipt()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        $receipts = Transaction::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('event')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.receipts', compact('wallet', 'receipts'));
    }

    public function history()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        $myContributions = Contribution::with('event')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalSpent = $myContributions->sum('amount') * config('scps.token_rate', 5);

        return view('student.history', compact('wallet', 'myContributions', 'totalSpent'));
    }

    // ========================================================================
    // 7. REPORTS
    // ========================================================================
    public function reports()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);
        $pesoPerToken = config('scps.token_rate', 5);

        $totalSpent = Contribution::where('user_id', $user->id)->sum('amount') * $pesoPerToken;
        $tokensUsed = Contribution::where('user_id', $user->id)->sum('amount');
        $totalPayments = Contribution::where('user_id', $user->id)->count();

        $topExpenses = Contribution::with('event')
            ->where('user_id', $user->id)
            ->orderByDesc('amount')
            ->limit(5)
            ->get();

        $monthlySpending = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = Contribution::where('user_id', $user->id)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('amount');
            
            $monthlySpending[] = [
                'month' => $month->format('M Y'),
                'amount' => $count * $pesoPerToken,
                'tokens' => $count
            ];
        }

        return view('student.reports', compact(
            'wallet', 'totalSpent', 'tokensUsed', 'totalPayments', 'topExpenses', 'monthlySpending'
        ));
    }

    // ========================================================================
    // 8. WALLET & TOP-UP
    // ========================================================================
    public function wallet()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);

        $recentTransactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')->limit(10)->get();

        $pendingRequests = TopUpRequest::where('user_id', $user->id)
            ->where('status', 'pending')->orderBy('created_at', 'desc')->get();

        $totalSpent = Transaction::where('user_id', $user->id)->where('type', 'payment')->sum('peso_amount');
        $totalTopUp = Transaction::where('user_id', $user->id)->where('type', 'top_up')->sum('peso_amount');

        return view('student.wallet', compact('wallet', 'recentTransactions', 'pendingRequests', 'totalSpent', 'totalTopUp'));
    }

    public function requestTopUpForm()
    {
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['token_balance' => 0]);
        $pendingRequests = TopUpRequest::where('user_id', $user->id)->where('status', 'pending')->orderBy('created_at', 'desc')->get();

        return view('student.request-topup', compact('wallet', 'pendingRequests'));
    }

    public function submitTopUpRequest(Request $request)
    {
        $request->validate(['peso_amount' => 'required|numeric|min:50']);

        $pesoPerToken = config('scps.token_rate', 5);
        $tokensRequested = ceil($request->peso_amount / $pesoPerToken);

        TopUpRequest::create([
            'user_id' => Auth::id(),
            'peso_amount' => $request->peso_amount,
            'tokens_requested' => $tokensRequested,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Top-up request submitted successfully! Please wait for admin approval.');
    }

    // ========================================================================
    // 9. PROFILE MANAGEMENT
    // ========================================================================
    public function profile()
    {
        $user = Auth::user();
        return view('student.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'section' => 'required|string|max:50',
            'course' => 'required|string|max:50',
        ]);
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'section' => $request->section,
            'course' => $request->course,
        ]);
        
        return back()->with('success', 'Profile updated successfully!');
    }
}