<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AddProductToStoreRequest extends FormRequest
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
            'is_active' => ['bail', 'required', 'boolean'],
            'price' => ['bail', 'nullable', 'numeric'],
            'discount' => ['bail', 'nullable', 'numeric'],
            'quantity' => ['bail', 'nullable', 'numeric'],
            'store_id' => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:stores,id'],
            'free_delivery' => ['bail', 'nullable', 'boolean'],
            'image' => ['bail', 'nullable', 'array'],
        ];
    }


    function validated($key = null, $default = null)
    {
        $product_price = $this->product->price;
        $categoryId = $this->product->categories()->first()->id;
        return array_merge(parent::validated(), [
            "price" => $product_price,
            "category_id" => $categoryId
        ]);
    }
}
