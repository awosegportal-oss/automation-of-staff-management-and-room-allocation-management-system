<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'staff_id' => ['required', 'string', 'size:5', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'department' => ['required', 'string', Rule::in(config('sams.departments'))],
            'grade_level' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'digits:11'],
            'gender' => ['required', 'string', 'in:Male,Female'],
            'location' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in(array_column(UserRole::cases(), 'value'))],
            'password' => ['required', Password::defaults()],
        ];
    }
}
