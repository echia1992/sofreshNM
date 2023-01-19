<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class UpdateProductRequest extends FormRequest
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
            "name" => ['bail', 'required', Rule::unique('products')->ignore($this->product->id)],
            "description" => ['bail', 'nullable', 'max:256'],
            "image" => ['bail', 'required', 'array'],
            "category_id" => ["bail", 'nullable', "exists:categories,id"],
            "price" => ['bail', 'required', 'numeric'],
            "discount" => ["bail", "nullable", "numeric"],
            "is_active" => [
                'bail', 
                'nullable', 
                Rule::in([true, false])
            ]
        ];
    }
    
    function messages()
    {
        return [
            'category_id.required' => 'A product needs to belong to a category',
            'category.exists' => 'The selected category does not exists',
            'store_id.required' => 'A product needs to belong to a store',
            'store_id.exists' => 'The selected store does not exists'
        ];
    }
}
