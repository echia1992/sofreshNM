<?php

namespace App\Http\Requests\SubAdmin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UpdateSubAdminRequest extends FormRequest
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
    public function rules(Request $request)
    {
        return [
            "name" => ['bail', 'required', 'string', 'max:256'],
            "email" => ['bail', 'required', 'email', Rule::unique('users')->ignore($request->input('email'))],
            "phone_no" => ['bail', 'required', 'digits:11', Rule::unique('users')->ignore($request->input('phone_no'))]
        ];
    }
}
