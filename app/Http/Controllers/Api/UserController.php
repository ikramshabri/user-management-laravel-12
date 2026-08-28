<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;

class UserController extends Controller
{
    public function index() { return User::query()->select('id','name','email','created_at','updated_at')->latest()->paginate(10); }
    public function store(StoreUserRequest $request) { return response()->json(User::create($request->safe()->only('name','email','password')), 201); }
    public function show(User $user) { return $user; }
    public function update(UpdateUserRequest $request, User $user) { $data = $request->safe()->only('name','email','password'); if (blank($data['password'] ?? null)) unset($data['password']); $user->update($data); return $user->fresh(); }
    public function destroy(User $user) { if ($user->is(request()->user())) return response()->json(['message' => 'Akun sendiri tidak dapat dihapus.'], 422); $user->delete(); return response()->noContent(); }
}
