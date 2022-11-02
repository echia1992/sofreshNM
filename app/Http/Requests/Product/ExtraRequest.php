<?php

namespace App\Http\Requests\Product;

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
            "name" => ["bail", "required", "unique:extras"],
            "price" => ["bail", "required", "numeric"],
            "category_id" => ["bail", "nullable", "exists:categories,id"],
            "product_id" => ["bail", "nullable", "exists:products,id"],
            "is_active" => ["bail","required", "nullable", Rule::in([true, false])]
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'An extra needs to belong to a category',
            'category.exists' => 'The selected category does not exists',
            'product_id.required' => 'A extra needs to belong to a product',
            'product_id.exists' => 'The selected product does not exists'
        ];
    }
}
