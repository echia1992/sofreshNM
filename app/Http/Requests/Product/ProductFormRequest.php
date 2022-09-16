<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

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
    public function rules()
    {
        return [
            "name" => ['bail', 'required'],
            "image" => ['bail', 'required', 'string'],
            "category_id" => ["bail", 'required', "exists:categories,id"],
            "store_id" => ["bail", 'required', "exists:stores,id"],
            "price" => ['bail', 'required', 'numeric'],
            "promo_price" => ["bail", "nullable", "numeric"] 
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
