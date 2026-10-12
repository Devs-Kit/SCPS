<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomPayment;
use App\Models\Event;          // ✅ Added missing import
use App\Models\Transaction;    // ✅ Added missing import

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share notification counts with all views
        View::composer('layouts.app', function ($view) {
            if (Auth::check() && Auth::user()->role === 'student') {
                $user = Auth::user();
                
                // ---------------------------------------------------------
                // 1. Count Pending Custom Payments
                // ---------------------------------------------------------
                $paidCustomPaymentIds = Transaction::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->whereNotNull('custom_payment_id')
                    ->pluck('custom_payment_id')
                    ->toArray();
                
                $pendingPaymentCount = CustomPayment::where('status', 'active')
                    ->where('expiration_date', '>=', now())
                    ->whereNotIn('id', $paidCustomPaymentIds)
                    ->count();

                // ---------------------------------------------------------
                // 2. Count Upcoming/Ongoing Events Not Yet Paid
                // ---------------------------------------------------------
                $paidEventIds = Transaction::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->whereNotNull('event_id')
                    ->pluck('event_id')
                    ->toArray();
                
                // ✅ This was missing in your code, causing the error
                $upcomingEventsCount = Event::whereIn('status', ['upcoming', 'ongoing'])
                    ->whereDate('event_date', '>=', now())
                    ->where(function ($query) use ($user) {
                        // Show events for everyone (null) OR specific to student's course
                        $query->whereNull('course')
                              ->orWhere('course', $user->course);
                    })
                    ->whereNotIn('id', $paidEventIds)
                    ->count();

                // Share variables with the view
                $view->with('pendingPaymentCount', $pendingPaymentCount);
                $view->with('upcomingEventsCount', $upcomingEventsCount);
                
            } else {
                // Default to 0 for guests or non-students (like admins)
                $view->with('pendingPaymentCount', 0);
                $view->with('upcomingEventsCount', 0);
            }
        });
    }
}