<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
// Assuming Wallet model might exist, if not we'll use DB facade

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        $countries = config('countries');
        return view('auth.signup', compact('countries'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'country' => 'required|string',
            'currency' => 'required|string',
        ]);

        // Validate currency against country map
        $countries = config('countries');
        $expectedCurrency = $countries[$request->country]['currency'] ?? null;

        if (!$expectedCurrency || $expectedCurrency !== $request->currency) {
            return back()->withErrors(['currency' => 'Invalid currency selected for this country.'])->withInput();
        }

        try {
            DB::beginTransaction();

            $user = new User();
            $user->username = $request->username;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->country = $request->country;
            $user->currency = $request->currency;
            $user->role = 'user';
            $user->status = 'active';
            $user->wallet_balance = 0.00;
            $user->save();

            // Insert into wallets table
            DB::table('wallets')->insert([
                'user_id' => $user->id,
                'balance' => 0.00,
                'bonus_balance' => 0.00, // Users start with zero balance
                'currency' => $request->currency,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('login')->with('success', 'Registration successful! Please log in to continue and claim your bonus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'An error occurred during registration. Please try again.'])->withInput();
        }
    }

    public function login(Request $request)
    {
        $loginInput = $request->input('login_input');

        $request->validate([
            'login_input' => 'required|string',
            'password' => 'required',
        ]);

        // Determine if input is email, phone, or username
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $fieldType = 'email';
        } elseif (preg_match('/^[0-9+\-\s()]+$/', $loginInput)) {
            $fieldType = 'phone';
        } else {
            $fieldType = 'username';
        }

        $credentials = [
            $fieldType => $loginInput,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'login_input' => 'The provided credentials do not match our records.',
        ])->onlyInput('login_input');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
