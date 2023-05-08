<?php

namespace App\Http\Requests\Product;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductFormRequest extends FormRequest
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
            'name' => [
                'bail',
                'required',
                Rule::unique('products', 'name')->ignore($this->product?->id),
            ],
            'description' => ['bail', 'nullable'],
            'image' => ['bail', 'required', 'array'],
            'category_id' => ['bail', 'required', 'exists:categories,id'],
            'extra_id' => ['bail', 'nullable', 'array', 'exists:extras,id'],
            'store_id' => ['bail', 'nullable', 'numeric', Rule::requiredIf(auth()->user()->role == Constants::SUB_ADMIN), 'exists:stores,id'],
            'quantity' => ['bail', 'nullable', Rule::requiredIf($request->store_id), 'numeric'],
            'price' => ['bail', 'required', 'numeric'],
            'discount' => ['bail', 'nullable', 'numeric'],
            'is_active' => [
                'bail',
                'nullable',
                Rule::in([true, false]),
            ],
        ];
    }

    public function messages()
    {
        return [
            'extra_id.required' => 'An extra needs to belong to a product',
            'extra.exists' => 'The selected extra does not exist',
            'category_id.required' => 'A product needs to belong to a category',
            'category.exists' => 'The selected category does not exists',
            'store_id.required' => 'A product needs to belong to a store',
            'store_id.exists' => 'The selected store does not exists',
        ];
    }
}
