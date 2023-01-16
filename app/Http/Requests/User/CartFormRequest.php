<?php

namespace App\Http\Requests\User;

use App\Rules\IfStoreHasMealPlan;
use App\Rules\IfStoreHasProduct;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CartFormRequest extends FormRequest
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
            "cart" => ['bail','required', 'array'],
            "cart.*.product_id" => [
                'bail', 
                'nullable',
                'exists:products,id'
                // new IfStoreHasProduct
            ],
            "cart.*.meal_plan_id" => [
                'bail', 
                'nullable', 
                'exists:products,id'
                // new IfStoreHasMealPlan
            ],
            "cart.*.plan_type_id" => [
                'bail', 
                'nullable', 
                'exists:plan_types,id'

                // new IfStoreHasMealPlan
            ],
            "cart.*.store_id" => ['bail', 'nullable', 'exists:stores,id'],
            "cart.*.cart_id" => ['bail', 'nullable', 'exists:carts,id'],
            "cart.*.quantity" => ['bail', 'required', 'numeric'],
            "cart.*.total_amount" => ['bail', 'required', 'numeric'],
            "cart.*.meta" => ['bail', 'nullable', 'array']
        ];
    }

    function messages()
    {
        return [
            'cart.*.product_id.exists' => 'This product cannot be found',
            'cart.*.meal_plan_id.exists' => 'This meal plan cannot be found',
            'cart.*.store_id.exists' => 'This store cannot be found'
        ];
    }
}
