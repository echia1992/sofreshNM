<?php

namespace App\Http\Requests\Admin\SubAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubAdminFormRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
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
            "name" => ['bail', 'required', 'string', 'max:256'],
            "email" => ['bail', 'required', 'email:filter', 'unique:users'],
            "phone_no" => ['bail', 'required', 'digits:11', 'unique:users'],
            "is_active" => ['bail', 'nullable', Rule::in([true, false])]
        ];
    }
}
