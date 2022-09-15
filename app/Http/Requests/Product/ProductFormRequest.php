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
            "image" => ['bail', 'string'],
            "category_id" => ["bail", "exists:categories,id"],
            "price" => ['bail', 'numeric'],
            "promo_price" => ["bail", "nullable", "numeric"] 
        ];
    }
}
