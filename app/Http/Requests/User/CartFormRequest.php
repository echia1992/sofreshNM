<?php

namespace App\Http\Requests\User;

use App\Rules\IfStoreHasMealPlan;
use App\Rules\IfStoreHasProduct;
use Illuminate\Foundation\Http\FormRequest;

class CartFormRequest extends FormRequest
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
            'cart' => ['bail', 'required', 'array'],
            //cart.products validation
            'cart.products' => ['bail', 'nullable', 'array'],
            'cart.products.*.product_id' => ['bail','nullable','exists:products,id'],
            'cart.products.*.quantity' => ['bail','required','numeric'],
            'cart.products.*.total_amount' => ['bail', 'required', 'numeric'],
            'cart.products.*.extras' => ['bail','array','nullable'],
            'cart.products.*.extras.*.extra_id' => ['bail','required','exists:extras,id'],
            'cart.products.*.extras.*.quantity' => ['bail','required','numeric'],
            'cart.products.*.extras.*.total_amount' => ['bail','required','numeric'],
            //cart.plans validation
            'cart.plans' => ['bail', 'nullable', 'array'],
            'cart.plans.*.plan_type_id' => ['bail','required','exists:plan_types,id'],
            'cart.plans.*.quantity' => ['bail','required','numeric'],
            'cart.plans.*.total_amount' => ['bail', 'required', 'numeric'],
            'cart.plans.*.plan_duration' => ['bail', 'required', 'numeric'],
            'cart.plans.*.plan_preference' => ['bail', 'nullable', 'string'],
            'cart.plans.*.delivery_start_date' => ['bail', 'nullable', 'date'],

        ];
    }

    public function messages() {
        return [
            'cart.products.*.product_id.exists' => 'One of the products in the cart cannot be found',
            'cart.products.*.extras.*.extra_id.exists' => 'One of the extras in the cart cannot be found',
            'cart.plans.*.plan_type_id.exists' => 'One of the plans in the cart cannot be found',
            'cart.*.store_id.exists' => 'This store cannot be found',
        ];
    }
}
