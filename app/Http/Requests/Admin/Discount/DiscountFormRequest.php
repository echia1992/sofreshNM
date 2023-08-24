<?php

namespace App\Http\Requests\Admin\Discount;

use App\Models\Discount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiscountFormRequest extends FormRequest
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
            'name' => ['bail', 'required', 'string', 'max:255'],
            'store_id' => ['bail', 'nullable', 'exists:stores,id'],
            'applied_to' => ['bail', 'required', Rule::in(['products', 'plan_types', 'selections'])],
            'type' => ['bail', 'required', Rule::in(['percentage', 'flat'])],
            'discount' => ['bail', 'required', 'numeric'],
            'start_date' => ['bail', 'required', 'date'],
            'end_date' => ['bail', 'required', 'date'],
            'is_active' => [
                'bail',
                'required',
                'boolean',
                // Rule::unique('discounts')->where(function ($query) {
                //     $query->where('is_active', true)
                //     ->orWhere('applied_to', Discount::PRODUCT)
                //         ->orWhere('applied_to', Discount::PLAN_TYPE);
                        
                // }),
            ],
            'selections.*' => ['bail', Rule::excludeIf(in_array(request()->type, ['products', 'plans'])), 'required_if:applied_to,selections', 'array'],
            'selections.products' => [
                'bail', 
                'nullable', 
                'array',
                'exists:products,id', 
                Rule::unique('product_on_discounts', 'product_id')->where(fn($q) => $q->where('is_active', true)),

            ],
            'selections.plan_types' => [
                'bail', 
                'nullable', 
                'array',
                'exists:plan_types,id', 
                Rule::unique('product_on_discounts', 'plan_type_id')
            ],
            // 'selection.*.percentage' => ['bail', 'required', 'numeric'],
        ];
    }

    public function messages() {
        return [
            'is_active.unique' => 'There is active discount for this type',
            'selections.products.unique' => 'One of the selected product is already on discount',
            'selections.plan_types.unique' => 'One of the selected plan type is already on discount',

        ];
    }
}
