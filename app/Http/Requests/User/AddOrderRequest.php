<?php

namespace App\Http\Requests\User;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AddOrderRequest extends FormRequest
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
        Log::info($this->order['customer_data']['email']);
        return [
            'order.store_id' => ['bail', 'nullable', 'exists:stores,id'],
            'order.delivery_type' => ['bail', 'required', Rule::in(['pickup', 'delivery'])],
            'order.free_delivery' => ['bail', 'required_if:order.delivery_type,delivery', 'boolean'],
            'order.meta' => ['bail', 'nullable', 'array'],
            'order.customer_data' => ['bail', 'nullable', 'array'],
            'order.customer_data.allergies' => ['bail', 'nullable', 'string'],
            'order.customer_data.expectant_mum' => ['bail', 'nullable', 'string'],
            'order.customer_data.name' => ['bail', 'required', 'string'],
            'order.customer_data.phone_no' => ['bail', 'required', 'numeric'],
            'order.customer_data.email' => ['bail', 'required', 'email'],

            // 'order.customer_data.existing_customer' => ['bail', 'nullable', 'boolean'],
            'order.recipient' => ['bail', 'nullable', 'array'],
            'order.recipient.recipient_name' => ['bail', 'nullable', 'string'],
            'order.recipient.recipient_mobile_number' => ['bail', 'nullable', 'digits:11'],
            'order.delivery_address' => ['bail', 'required_if:order.delivery_type,delivery'],
            'order.delivery_fee' => ['bail', 'required_if:order.delivery_type,delivery'],
            'order.coupon_code' => ['bail', 'nullable', 'string', Rule::exists('coupons', 'code')->where('is_active', true)]
        ];
    }

    public function messages() {
        return [
            'order.delivery_address.required_if' => 'The delivery address is required if order type is delivery',
            'order.delivery_fee.required_if' => 'The delivery fee is required if order type is delivery',
            'order.coupon_code.exists' => 'The coupon code is not valid'
        ];
    }
}
