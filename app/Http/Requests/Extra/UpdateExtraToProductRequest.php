<?php

namespace App\Http\Requests\Extra;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExtraToProductRequest extends FormRequest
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
            'is_active' => ['bail', 'required', Rule::in([false, true])],
            'price' => ['bail', 'nullable', 'numeric'],
            'discount' => ['bail', 'nullable', 'numeric'],
            'quantity' => ['bail', 'required', 'numeric'],
            'product_id' => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:products,id'],
            'image' => ['bail', 'nullable', 'array'],
        ];
    }
}
