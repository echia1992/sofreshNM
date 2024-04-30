<?php

namespace App\Http\Requests\Admin\Discount;

use App\Models\Discount;
use App\Rules\IsActiveRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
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
            'discount' => ['bail', 'required', 'numeric', 'min:1'],
            'start_date' => ['bail', 'required', 'date', 'after_or_equal:'.now()->format('Y-m-d')],
            'end_date' => ['bail', 'required', 'date', 'after_or_equal:start_date'],
            'is_active' => [
                'bail',
                'required',
                'boolean',
                new IsActiveRule
                // Rule::unique('discounts')->where(function ($query) {
                //     if(request()->applied_to === Discount::PRODUCT)
                //         $query->where('is_active', true)->where('applied_to', Discount::PRODUCT);
                //     if(request()->applied_to === Discount::PLAN_TYPE)
                //         $query->where('is_active', true)->where('applied_to', Discount::PLAN_TYPE);
                //     if(request()->applied_to === Discount::SELECTION)
                //         return false;

                   
                // }),
            ],
            'selections.*' => ['bail', Rule::excludeIf(in_array(request()->applied_to, ['products', 'plan_types'])), 'required_if:applied_to,selections', 'array'],
            'selections.products' => [
                Rule::excludeIf(in_array(request()->applied_to, ['products', 'plan_types'])),
                'bail', 
                'nullable', 
                'array',
                'exists:products,id', 
                Rule::unique('product_on_discounts', 'product_id')->where(fn($q) => $q->where('is_active', true)),

            ],
            'selections.plan_types' => [
                Rule::excludeIf(in_array(request()->applied_to, ['products', 'plan_types'])),
                'bail', 
                'nullable', 
                'array',
                'exists:plan_types,id', 
                Rule::excludeIf(request()->isMethod('put')),
                Rule::unique('product_on_discounts', 'plan_type_id')->where(fn($q) => $q->where('is_active', true))
            ],
            // 'selection.*.percentage' => ['bail', 'required', 'numeric'],
        ];
    }

    public function messages() {
        return [
            'is_active.unique' => 'You have an active discount to all ' . request()->applied_to,
            'selections.products.unique' => 'One of the selected product is already on discount',
            'selections.plan_types.unique' => 'One of the selected plan type is already on discount',

        ];
    }
}
