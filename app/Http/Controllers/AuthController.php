<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityLogService;
use App\Models\User;


class AuthController extends Controller
{
    // Process the login form
    public function postLogin(Request $request)
    {
        // Validate the form data
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',            
            'password.required' => 'Password is required',
        ]);

        // Attempt to login the user
        if(Auth::attempt($credentials)){
            // Authentication passed...

            // Log the Activity
            ActivityLogService::log(
                'user.login',
                Auth::user(),
                [
                    'email' => Auth::user()->email,
                    'role' => Auth::user()->role
                ]
            );
            return redirect()->route('dashboard');
        }

        // If login fails, redirect back with error message
        return back()
            ->with(['error' => 'Invalid credentials'])->onlyInput('email');
    }

    // Process the Logout
    public function logout()
    {
        // Log the Activity
        ActivityLogService::log(
            'user.logout',
            Auth::user(),
            [
                'email' => Auth::user()->email,
                'role' => Auth::user()->role
            ]
        );

        Auth::logout();
        Session::flush();
        return redirect()->route('login');
    }

    // Process the Registration form
    public function postRegister(Request $request)
    {
        // Validate the user input from the form
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'middlename' => 'nullable|string|max:255',
            'lastname' => 'required|string|max:255',
            'qualifier' => 'nullable|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'firstname.required' => 'First name is required',
            'lastname.required' => 'Last name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Passwords confirmation does not match',
        ]);

        // Create the new user
        try {
            $user = DB::transaction(function () use ($validated) {
                return User::create([
                    'firstname' => $validated['firstname'],
                    'middlename' => $validated['middlename'] ?? null,
                    'lastname' => $validated['lastname'],
                    'qualifier' => $validated['qualifier'] ?? null,
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'from_registration' => 1
                ]);
            });

            // Log the Activity
            ActivityLogService::log(
                'user.register',
                $user,
                [
                    'email' => $user->email,
                    'role' => $user->role,
                    'from_registration' => $user->from_registration ? 'Inorganic' : 'Organic'
                ]
            );

            // Redirect to login page after successful registration
            return redirect()->route('login')
                ->with('success', 'Registration successfull! You can now login.');

        } catch (\Exception $e) {
            // Handle the exception provide error $e in logs
            \Log::error('Registration failed: ' . $e->getMessage());

            // Redirect back with error message
            return back()
                ->with('error', 'Unable to create account. Please contact support.')
                ->withInput($request->except('password', 'password_confirmation'));
        }

    }
}
