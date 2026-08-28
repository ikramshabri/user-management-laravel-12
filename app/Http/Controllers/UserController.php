<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index() { return view('users.index', ['users' => User::query()->select('id','name','email','created_at')->latest()->paginate(10)]); }
    public function create() { return view('users.create'); }
    public function store(StoreUserRequest $request): RedirectResponse { User::create($request->safe()->only('name','email','password')); return to_route('users.index')->with('success', 'User berhasil ditambahkan.'); }
    public function edit(User $user) { return view('users.edit', compact('user')); }
    public function update(UpdateUserRequest $request, User $user): RedirectResponse { $data = $request->safe()->only('name','email','password'); if (blank($data['password'] ?? null)) unset($data['password']); $user->update($data); return to_route('users.index')->with('success', 'User berhasil diperbarui.'); }
    public function destroy(User $user): RedirectResponse { if ($user->is(auth()->user())) return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.'); $user->delete(); return to_route('users.index')->with('success', 'User berhasil dihapus.'); }
}
