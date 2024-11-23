<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComplainFormRequest extends FormRequest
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
            'name' => ['bail', 'required', 'max:256'],
            'email' => ['bail', 'required', 'email:filter', 'max:256'],
            'phone_no' => ['bail', 'required', 'numeric', 'digits:11'],
            'subject' => ['bail', 'required', Rule::in(["Complaint", "Inquiry", "Suggestion"])],
            'content' => ['bail', 'required', 'max:256'],
            'is_active' => ['bail', 'nullable', 'boolean']
        ];
    }
}
