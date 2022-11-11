<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AddCheckOutRequest extends FormRequest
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
            "checkout.store_id" => ['bail', 'required', 'exists:stores,id'],
            "checkout.carts_id" => ['bail','required', 'array', 'exists:carts,id'],
            "checkout.delivery_type" => ['bail','required', Rule::in(['pickup', 'order'])],
            "courier.name" => ['bail', 'required_if:checkout.delivery_type,order', 'string'],
            "courier.redis_key" => ['bail', 'required_if:checkout.delivery_type,order', 'string'],
            "courier.rate_id" => ['bail', 'required_if:checkout.delivery_type,order', 'string'],
            "courier.to_address" => ['bail', 'required_if:checkout.delivery_type,order', 'string'],
            "courier.estimated_days" => ['bail', 'required_if:checkout.delivery_type,order', 'string'],
            "courier.delivery_fee" => ['bail', 'required_if:checkout.delivery_type,order'],
            "courier.meta" => ['bail', 'nullable'],
            "transaction.transaction_id" => ['bail', 'required'],
            "transaction.reference" => ['bail', 'required'],
        ];
    }
}
