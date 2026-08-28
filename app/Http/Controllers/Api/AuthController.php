<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(StoreUserRequest $request)
    {
        $token = Str::random(60);
        $user = User::create([...$request->safe()->only('name', 'email', 'password'), 'api_token' => hash('sha256', $token)]);
        return response()->json(['message' => 'Registrasi berhasil.', 'token' => $token, 'user' => $user], 201);
    }
    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        $user = User::where('email', $data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) return response()->json(['message' => 'Email atau password tidak valid.'], 422);
        $token = Str::random(60); $user->update(['api_token' => hash('sha256', $token)]);
        return response()->json(['message' => 'Login berhasil.', 'token' => $token, 'user' => $user]);
    }
}
