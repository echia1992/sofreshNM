<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "name" => ['bail', 'required', 'string', 'max:40'],
            "email" => ['bail', 'required', 'email:filter', Rule::unique('users')->ignore($this->user->id)],
            "phone_no" => ['bail', 'required', 'digits:11', Rule::unique('users')->ignore($this->user->id)],
            "is_active" => ['bail', 'nullable', Rule::in([true, false])],
            "password" => ['bail', 'nullable', Password::default()],
            "address" => ['bail', 'nullable', "max:200"]
        ];

    }
}
