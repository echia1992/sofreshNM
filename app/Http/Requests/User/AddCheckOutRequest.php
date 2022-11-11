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
            "courier.name" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.redis_key" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.rate_id" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.to_address" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.estimated_days" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.delivery_fee" => ['sometimes', 'required_if:checkout.delivery_type,order'],
            "courier.meta" => ['sometimes', 'nullable'],
            "transaction.transaction_id" => ['bail', 'required'],
            "transaction.reference" => ['bail', 'required'],
        ];
    }
}
