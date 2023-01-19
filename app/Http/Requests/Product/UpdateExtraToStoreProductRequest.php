<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExtraToStoreProductRequest extends FormRequest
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
                "price" => ['bail', 'nullable', 'numeric'],
                'quantity' => ['bail', 'required', 'numeric'],
                "store_id" => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:stores,id'],
                "product_id" => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:products,id'],
                "discount" => ['bail', 'nullable', 'numeric'],
                "image" => ['bail', 'nullable', 'array']
        ];
    }
}
