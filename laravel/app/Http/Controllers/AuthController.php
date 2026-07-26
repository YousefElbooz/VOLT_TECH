<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if ($this->authService->attemptLogin($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            \App\Models\ActivityLog::log('LOGIN', 'User authenticated successfully.');
            return redirect()->intended('/shop');
        }

        \App\Models\ActivityLog::log('LOGIN_FAILED', 'Failed login attempt for ' . $request->input('email'));

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function register(RegisterRequest $request)
    {
        $this->authService->registerUser($request->validated());
        $request->session()->regenerate();

        return redirect('/shop');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return redirect('/')->with('success', 'LOGGED OUT SUCCESSFULLY.');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No Volt account registered with this email address.',
            ]);
        }

        if ($request->filled('new_password')) {
            $request->validate([
                'new_password' => 'required|min:6',
            ]);
            $user->password = Hash::make($request->new_password);
            $user->save();

            return back()->with('success', 'PASSWORD RESET SUCCESSFUL! YOU CAN NOW LOGIN WITH YOUR NEW PASSWORD.');
        }

        return back()->with('success', 'PASSWORD RESET INSTRUCTIONS SENT TO ' . strtoupper($request->email));
    }
}
