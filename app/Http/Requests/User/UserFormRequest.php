<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserFormRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize() {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules() {
        return [
            'name' => ['bail', 'required', 'string', 'max:256'],
            'email' => [
                'bail',
                'required',
                'email:filter',
                Rule::unique('users', 'email')->ignore($this->user?->id),
            ],
            'phone_no' => [
                'bail',
                'required',
                'digits:11',
                Rule::unique('users', 'phone_no')->ignore($this->user?->id),
            ],
            'gender' => ['bail', 'nullable', Rule::in(['Male', 'Female'])],
            'address' => ['bail', 'nullable', 'max:200'],
            'is_active' => ['bail', 'nullable', Rule::in([true, false])],
            'password' => ['sometimes', 'nullable', 'confirmed', Password::default()],
        ];
    }
}
