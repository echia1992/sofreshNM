<?php

namespace App\Http\Requests\Extra;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class ExtraRequest extends FormRequest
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
            "name" => ["bail", "required", "unique:extras,name"],
            "description" => ["bail", "nullable"],
            "price" => ["bail", "required", "numeric"],
            "image" => ['bail', 'required', 'array'],
            "discount" => ["bail", "nullable", "numeric"],
            "quantity" => ['bail', 'nullable', Rule::requiredIf($request->store_id), 'numeric'],
            // "category_id" => ["bail", "nullable", "exists:categories,id"],
            "product_id" => ["bail", "required", "numeric", "exists:products,id"],
            "store_id" => ["bail", 'nullable', 'numeric', Rule::requiredIf(auth()->user()->role == Constants::SUB_ADMIN), "exists:stores,id"],
            "is_active" => ["bail","nullable", Rule::in([true, false])]
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'An extra needs to belong to a category',
            'category.exists' => 'The selected category does not exists',
            'product_id.required' => 'A extra needs to belong to a product',
            'product_id.exists' => 'The selected product does not exists',
            'store_id.exists' => 'The selected store does not exists'
        ];
    }
}
