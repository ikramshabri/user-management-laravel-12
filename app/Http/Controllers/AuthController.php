<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
    public function register(StoreUserRequest $request): RedirectResponse {
        $user = User::create($request->safe()->only('name', 'email', 'password'));
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('users.index')->with('success', 'Registrasi berhasil. Selamat datang!');
    }
    public function showLogin() { return view('auth.login'); }
    public function login(Request $request): RedirectResponse {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (! Auth::attempt($data, $request->boolean('remember'))) return back()->withErrors(['email' => 'Email atau password tidak valid.'])->onlyInput('email');
        $request->session()->regenerate(); return redirect()->intended(route('users.index'));
    }
    public function logout(Request $request): RedirectResponse { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login'); }
}
