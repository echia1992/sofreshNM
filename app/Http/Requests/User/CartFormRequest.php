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
            'cart.*.product_id' => [
                'bail',
                'nullable',
                'exists:products,id',
                // new IfStoreHasProduct
            ],
            'cart.*.plan_type_id' => [
                'bail',
                'nullable',
                'exists:plan_types,id',

                // new IfStoreHasMealPlan
            ],
            'cart.*.quantity' => ['bail', 'required', 'numeric'],
            'cart.*.total_amount' => ['bail', 'required', 'numeric'],
            'cart.*.duration' => ['bail', 'nullable', 'numeric'],
            'cart.*.adjustment' => ['bail', 'nullable', 'string'],
            'cart.*.extras' => [
                'bail',
                'array',
                'nullable',
            ],
            'cart.*.store_id' => ['bail', 'nullable', 'exists:stores,id'],
            'cart.*.cart_id' => ['bail', 'nullable', 'exists:carts,id'],

            'cart.*.meta' => ['bail', 'nullable', 'array'],
        ];
    }

    public function messages() {
        return [
            'cart.*.product_id.exists' => 'This product cannot be found',
            'cart.*.plan_type_id.exists' => 'This plan cannot be found',
            'cart.*.store_id.exists' => 'This store cannot be found',
        ];
    }
}
