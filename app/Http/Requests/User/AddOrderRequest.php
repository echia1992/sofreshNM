<?php

namespace App\Http\Requests\User;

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
        // Log::info($cartFormRequest->validated());
        return [
            'order.store_id' => ['bail', 'required', 'exists:stores,id'],
            // "order.carts_id" => ['bail','required', 'array', Rule::exists('carts', 'id')->where(function($query){
            //     return $query->where('is_active', true);
            // })],
            'order.delivery_type' => ['bail', 'required', Rule::in(['pickup', 'delivery'])],
            'order.meta' => ['bail', 'nullable', 'array'],
            'order.customer_data' => ['bail', 'nullable', 'array'],
            'order.customer_data.allergies' => ['bail', 'nullable', 'string'],
            'order.customer_data.expectant_mum' => ['bail', 'nullable', 'boolean'],
            'order.customer_data.existing_customer' => ['bail', 'nullable', 'boolean'],
            'order.recipient' => ['bail', 'nullable', 'array'],
            'order.recipient.name' => ['bail', 'nullable', 'string'],
            'order.recipient.mobile_number' => ['bail', 'nullable', 'digits:11'],
            'order.delivery_address' => ['bail', 'required_if:order.delivery_type,delivery'],
            'order.delivery_fee' => ['bail', 'required_if:order.delivery_type,delivery'],
        ];
    }

    public function messages() {
        return [
            'order.carts_id.exists' => 'This Cart is not active',
            'order.delivery_address.required_if' => 'The delivery address is required if order type is delivery',
            'order.delivery_fee.required_if' => 'The delivery fee is required if order type is delivery',
        ];
    }
}
