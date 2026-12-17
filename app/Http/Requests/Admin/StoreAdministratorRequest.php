<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreAdministratorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_super_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.current_password' => __('admin.current_password_invalid'),
            'password.confirmed' => __('admin.password_confirmation_mismatch'),
            'password.min' => __('admin.password_minimum', ['min' => 12]),
            'password.mixed' => __('admin.password_mixed_case'),
            'password.numbers' => __('admin.password_number_required'),
            'password.symbols' => __('admin.password_symbol_required'),
        ];
    }
}
