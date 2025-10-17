<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CreditsWallet;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): Response
    {
        // Normalize email to lowercase to ensure consistent validation and uniqueness
        if ($request->has('email')) {
            $request->merge(['email' => Str::lower($request->input('email'))]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // remove unsupported 'lowercase' rule and ensure unique uses the users table
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'language' => $request->language ?? 'en',
        ]);

        // Create credit wallet with initial free credits
        CreditsWallet::create([
            'user_id' => $user->id,
            'credits_balance' => config('thumbnail_maker.free_credits', 5),
            'total_earned' => config('thumbnail_maker.free_credits', 5),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent();
    }
}