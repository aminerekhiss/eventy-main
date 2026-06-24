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
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'regex:/^[A-Za-z\s]+$/',
                'max:255',
                'unique:AR_users,name'
            ],
            'email' => [
                'required',
                'string',
            ],
            'phone_number' => [
                'required',
                'regex:/^\+216\d{8}$/',
                'unique:AR_users,phone_number'
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],
        ]);
    
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
        ]);
    
        event(new Registered($user));
        Auth::login($user);
    
        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }
    
}
