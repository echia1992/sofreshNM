<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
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
            "checkout" => ['bail','required', 'array'],
            "checkout.*.store_id" => ['bail', 'required', 'exists:stores,id'],
            "checkout.*.carts_id" => ['bail','required', 'array', 'exists:carts,id'],
            "courier" => ['bail','required', 'array'],
            "courier.*.name" => ['bail', 'required', 'string'],
            "courier.*.redis_key" => ['bail', 'required', 'string'],
            "courier.*.rate_id" => ['bail', 'required', 'string'],
            "courier.*.to_address" => ['bail', 'required', 'string'],
            "courier.*.estimated_days" => ['bail', 'required', 'string'],
            "courier.*.meta" => ['bail', 'nullable']
        ];
    }
}
