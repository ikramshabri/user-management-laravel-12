<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { $user = $this->route('user'); return [
        'name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z]+(?: [A-Za-z]+)*$/'],
        'email' => ['required', 'email:rfc,dns', 'max:255', Rule::unique('users', 'email')->ignore($user)],
        'password' => ['nullable', 'string', 'min:6', 'regex:/[a-zA-Z]/', 'regex:/[0-9]/', 'regex:/[A-Z]/', 'regex:/[^A-Za-z0-9]/', 'confirmed'],
    ]; }
    public function messages(): array { return (new StoreUserRequest)->messages(); }
}
