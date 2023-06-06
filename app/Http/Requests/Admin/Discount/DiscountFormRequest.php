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
            'store_id' => ['bail', 'nullable', 'exists:stores,id'],
            'type' => ['bail', 'required', Rule::in(['product', 'plan', 'selection'])],
            'discount_type' => ['bail', 'required', Rule::in(['percentage', 'flat'])],
            'amount' => ['bail', 'required', 'numeric'],
            'from' => ['bail', 'required', 'date'],
            'to' => ['bail', 'required', 'date'],
            'is_active' => [
                'bail',
                'required',
                Rule::in([true, false]),
                Rule::unique('discounts')->where(function ($query) {
                    $query->where('type', Discount::PRODUCT)
                        ->orWhere('type', Discount::PLAN)
                        ->where('is_active', true);
                }),
            ],
            'selection' => ['bail', Rule::excludeIf(in_array(request()->type, ['product', 'plan'])), 'required_if:type,selection', 'array'],
            'selection.*.product_id' => ['bail', 'nullable', 'exists:products,id', 'unique:product_on_discounts'],
            'selection.*.plan_type_id' => ['bail', 'nullable', 'exists:plan_types,id', 'unique:product_on_discounts'],
            // 'selection.*.percentage' => ['bail', 'required', 'numeric'],
        ];
    }

    public function messages() {
        return [
            'is_active.unique' => 'There is active discount for this type',
            'selection.*.product_id.unique' => 'One of the selected product / plan is already on discount',
        ];
    }
}
