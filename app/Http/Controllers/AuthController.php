<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function AuthCheck()
    {
        if (Auth::check()) {
            return redirect()->route('chat.index');
        } else {
            return redirect()->route('login');
        }
    }
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function authenticate(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $user = User::where('email', $data['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'User not found.',
            ]);
        }
        if (!Hash::check($data['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid password.',
            ]);
        }
        $request->session()->regenerate();
        Auth::login($user);
        return redirect()->intended('/chat');
    }

    public function store(RegisterRequest $request)
    {

        $data = $request->validated();
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('chat.index')->with('success', 'Registration successful. Welcome to the chat!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
