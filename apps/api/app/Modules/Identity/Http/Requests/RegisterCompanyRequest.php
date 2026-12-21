<?php

namespace App\Modules\Identity\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterCompanyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'company.name' => ['required', 'string', 'max:120'],
            'user.name' => ['required', 'string', 'max:120'],
            'user.email' => ['required', 'email', 'unique:users,email'],
            'user.password' => ['required', Password::min(8)],
        ];
    }
}
