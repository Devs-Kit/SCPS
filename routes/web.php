<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request; // ✅ Added missing Request import
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;

// =============================================================================
// 1. HOME REDIRECT
// =============================================================================
Route::get('/', function () {
    $currentUser = Auth::user();
    if ($currentUser) {
        return $currentUser->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }
    return redirect()->route('login');
});

// =============================================================================
// 2. GUEST ROUTES (Login, Register, Password Reset)
// =============================================================================
Route::middleware('guest')->group(function () {
    
    // --- Login ---
    Route::get('/login', fn() => view('auth.login'))->name('login');

    Route::post('/login', function (Request $request) {
        $request->validate([
            'login' => 'required|string', 
            'password' => 'required|string'
        ]);
        
        $loginType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'school_id';

        if (Auth::attempt([$loginType => $request->login, 'password' => $request->password], $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            return $user->role === 'admin'
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('student.dashboard'));
        }
        
        return back()->withErrors(['login' => 'Invalid credentials.'])->onlyInput('login');
    });

    // --- Register ---
    Route::get('/register', fn() => view('auth.register'))->name('register');

    Route::post('/register', function (Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'school_id' => ['required', 'string', 'max:50', 'unique:users,school_id', 'regex:/^[A-Z]\d{2}-\d{5}$/'],
            'course' => 'required|string|max:50', 
            'section' => 'required|string|max:10',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'school_id' => $request->school_id,
            'course' => $request->course, 
            'section' => $request->section,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student',
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please log in.');
    });

    // --- Password Reset Routes (Must be in guest middleware) ---
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email');

    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
        // ✅ Fixed: Added missing closing bracket and semicolon here
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    })->name('password.update');
});

// =============================================================================
// 3. LOGOUT ROUTE
// =============================================================================
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// =============================================================================
// 4. STUDENT ROUTES (Protected by Auth)
// =============================================================================
Route::middleware(['auth'])->group(function () {
    // Dashboard & Profile
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::put('/student/profile', [StudentController::class, 'updateProfile'])->name('student.profile.update');
    Route::get('/student/wallet', [StudentController::class, 'wallet'])->name('student.wallet');

    // Payments
    Route::get('/student/payment', [StudentController::class, 'payment'])->name('student.payment');
    Route::post('/student/pay-custom-payment', [StudentController::class, 'payCustomPayment'])->name('student.pay-custom-payment');
    Route::post('/student/pay', [StudentController::class, 'pay'])->name('student.pay');
    Route::post('/student/contribute', [StudentController::class, 'contribute'])->name('student.contribute');

    // Top-Up Requests
    Route::get('/student/request-topup', [StudentController::class, 'requestTopUpForm'])->name('student.request-topup');
    Route::post('/student/submit-topup', [StudentController::class, 'submitTopUpRequest'])->name('student.submit-topup');
    Route::get('/student/topup-history', [StudentController::class, 'topUpHistory'])->name('student.topup-history');

    // History & Records
    Route::get('/student/transactions', [StudentController::class, 'transactions'])->name('student.transactions');
    Route::get('/student/receipts', [StudentController::class, 'receipts'])->name('student.receipts');
    Route::get('/student/receipt/{id}', [StudentController::class, 'receipt'])->name('student.receipt');
    Route::get('/student/reports', [StudentController::class, 'reports'])->name('student.reports');
    Route::get('/student/history', [StudentController::class, 'history'])->name('student.history');
});

// =============================================================================
// 5. ADMIN ROUTES (Protected by Auth + Role Middleware)
// =============================================================================
Route::middleware(['auth', 'role'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Token Management
    Route::get('/admin/tokens', [AdminController::class, 'tokens'])->name('admin.tokens');
    Route::post('/admin/add-tokens', [AdminController::class, 'addTokens'])->name('admin.addTokens');
    Route::post('/admin/deduct-tokens', [AdminController::class, 'deductTokens'])->name('admin.deductTokens');

    // Top-Up Requests
    Route::get('/admin/topup-requests', [AdminController::class, 'topUpRequests'])->name('admin.topup-requests');
    Route::post('/admin/approve-topup/{id}', [AdminController::class, 'approveTopUpRequest'])->name('admin.approve-topup');
    Route::post('/admin/reject-topup/{id}', [AdminController::class, 'rejectTopUpRequest'])->name('admin.reject-topup');

    // Students
    Route::get('/admin/students', [AdminController::class, 'students'])->name('admin.students');
    Route::delete('/admin/students/{id}', [AdminController::class, 'destroyStudent'])->name('admin.students.destroy');
    Route::get('/admin/students/course/{course}', [AdminController::class, 'getStudentsByCourse'])->name('admin.students.course');

    // Transactions & Reports
    Route::get('/admin/transactions', [AdminController::class, 'transactions'])->name('admin.transactions');
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');

    // Blockchain
    Route::get('/admin/blockchain', [AdminController::class, 'blockchainLedger'])->name('admin.blockchain');
    Route::post('/admin/verify-blockchain', [AdminController::class, 'verifyBlockchain'])->name('admin.verifyBlockchain');

    // Events
    Route::get('/admin/events-list', [AdminController::class, 'eventsList'])->name('admin.events-list');
    Route::post('/admin/event', [AdminController::class, 'addEvent'])->name('admin.addEvent');
    Route::get('/admin/event/{id}/payments', [AdminController::class, 'eventPayments'])->name('admin.event-payments');
    Route::delete('/admin/event/{id}', [AdminController::class, 'deleteEvent'])->name('admin.deleteEvent');
    Route::put('/admin/event/{id}', [AdminController::class, 'updateEvent'])->name('admin.updateEvent');

    // Custom Payments
    Route::get('/admin/custom-payments', [AdminController::class, 'customPaymentsPage'])->name('admin.custom-payments');
    Route::post('/admin/create-custom-payment', [AdminController::class, 'createCustomPayment'])->name('admin.create-custom-payment');
    Route::delete('/admin/delete-custom-payment/{id}', [AdminController::class, 'deleteCustomPayment'])->name('admin.delete-custom-payment');

    // =============================================================================
// EMAIL VERIFICATION ROUTES
// =============================================================================
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('student.dashboard')->with('success', 'Your email has been verified! You can now access the system.');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
});