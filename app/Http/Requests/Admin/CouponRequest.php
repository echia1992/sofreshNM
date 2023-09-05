<?php

namespace App\Http\Requests\Admin;

use App\Enums\CouponTypeEnum;
use App\Models\Coupon;
use App\Models\Discount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CouponRequest extends FormRequest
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
            'name' => [
                'bail',
                'required',
                'string',
                'max:256',
                Rule::unique(Coupon::class, 'name')->ignore($this->coupon?->id)
            ],
            'type' => [
                'bail',
                'required',
                new Enum(CouponTypeEnum::class)
            ],
            'amount_type' => ['bail', 'required', Rule::in(['flat', 'percentage'])],
            'amount' => ['bail', 'required', 'numeric', 'min:1'],
            'no_of_use' => ['bail', 'required', 'numeric', 'min:1'],
            'start_date' => ['bail', 'required', 'date', 'after_or_equal:'.now()->format('Y-m-d')],
            'end_date' => ['bail','required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['bail', 'nullable']
        ];
    }

}
