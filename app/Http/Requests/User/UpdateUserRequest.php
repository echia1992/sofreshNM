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
            "email" => ['bail', 'required', 'email:rfc,dns' ,'exists:users,email'],
            "phone_no" => ['bail', 'required', 'digits:11','exists:users,phone_no'],
            "is_active" => ['bail', 'nullable', Rule::in([true, false])],
            "password" => ['bail', 'required'],
            "address" => ['bail', 'nullable', "max:200"]
        ];

    }
}
