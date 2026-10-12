<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration page.
     */
    public function create()
    {
        // Return the Blade view (not Inertia, since you are using Blade templates)
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:255', 
                'regex:/^[a-zA-Z\s]{3,50}$/'
            ],
            'school_id' => [
                'required', 
                'string', 
                'max:50', 
                'unique:users,school_id', // Prevents duplicate School IDs
                'regex:/^[A-Z]\d{2}-\d{5}$/' // Enforces E24-00832 format
            ],
            'course' => ['required', 'string', 'max:50'],
            'section' => ['required', 'string', 'max:10'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            // Custom, user-friendly error messages
            'school_id.unique' => 'This School ID is already registered. Please use a different ID or Log In.',
            'school_id.regex' => 'Invalid School ID format. It must be 1 letter, 2 digits, a hyphen, and 5 digits (e.g., E24-00832).',
            'name.regex' => 'Full name must be at least 3 characters and contain only letters and spaces.',
        ]);

        // Create the user with all the new fields
        $user = User::create([
            'name' => $request->name,
            'school_id' => $request->school_id,
            'course' => $request->course,
            'section' => $request->section,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', // Automatically assign the student role
        ]);

        // Fire the registered event (triggers email verification if enabled)
        event(new Registered($user));

        // Log the user in immediately
        Auth::login($user);

        // Redirect to the student dashboard
        return redirect()->route('dashboard');
    }
}