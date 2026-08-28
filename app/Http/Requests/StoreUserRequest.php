<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return [
        'name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z]+(?: [A-Za-z]+)*$/'],
        'email' => ['required', 'email:rfc,dns', 'max:255', Rule::unique('users', 'email')],
        'password' => ['required', 'string', 'min:6', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
    ]; }
    public function messages(): array { return [
        'name.regex' => 'Nama hanya boleh berisi huruf dan spasi, serta harus diawali huruf.',
        'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
        'password.min' => 'Password minimal 6 karakter.',
        'password.regex' => 'Password harus memiliki huruf, angka, huruf kapital, dan karakter spesial.',
        'password.confirmed' => 'Konfirmasi password tidak sesuai.',
    ]; }
}
