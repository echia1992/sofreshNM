<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OutletRequest extends FormRequest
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
            'name' => ['bail', 'required', Rule::unique('outlets', 'name')->ignore($this->outlet?->id)],
            'phone_no' => ['bail', 'required'],
            'address' => ['bail', 'required'],
            'delivery_option' => ['bail', 'required'],
            "is_active" => ['bail', 'nullable', 'boolean'],
            'image' => ['bail', 'required', 'url']
        ];
    }
}
