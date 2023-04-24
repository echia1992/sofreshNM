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
            "order.store_id" => ['bail', 'required', 'exists:stores,id'],
            "order.carts_id" => ['bail','required', 'array', Rule::exists('carts', 'id')->where(function($query){
                return $query->where('is_active', true);
            })],
            "order.delivery_type" => ['bail','required', Rule::in(['pickup', 'delivery'])],
            "order.meta" => ['bail', 'nullable', 'array'],
            "customer_data" => ['bail', 'nullable', 'array'],
            "order.delivery_address" => ['bail', 'required_if:order.delivery_type,delivery'],
            "order.delivery_fee" => ['bail', 'required_if:order.delivery_type,delivery']
            // "courier.name" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.redis_key" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.rate_id" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.to_address" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.estimated_days" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.delivery_fee" => ['sometimes', 'required_if:order.delivery_type,order'],
            // "courier.meta" => ['sometimes', 'nullable'],
        ];
    }

    function messages(){
        return [
            'order.carts_id.exists' => 'This Cart is not active'
        ];
    }
}
