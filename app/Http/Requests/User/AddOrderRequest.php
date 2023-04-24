<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AddOrderRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;
    private $cartFormRequest;

    function __construct(){
        $this->cartFormRequest = new CartFormRequest();
    }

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
        // Log::info($cartFormRequest->validated());
        return [
            "order.store_id" => ['bail', 'required', 'exists:stores,id'],
            // "order.carts_id" => ['bail','required', 'array', Rule::exists('carts', 'id')->where(function($query){
            //     return $query->where('is_active', true);
            // })],
            "order.delivery_type" => ['bail','required', Rule::in(['pickup', 'delivery'])],
            "order.meta" => ['bail', 'nullable', 'array'],
            "customer_data" => ['bail', 'nullable', 'array'],
            "order.delivery_address" => ['bail', 'required_if:order.delivery_type,delivery'],
            "order.delivery_fee" => ['bail', 'required_if:order.delivery_type,delivery']
        ];
    }

    function messages(){
        return [
            'order.carts_id.exists' => 'This Cart is not active',
            "order.delivery_address.required_if" => "The delivery address is required if order type is delivery",
            "order.delivery_fee.required_if" => "The delivery fee is required if order type is delivery"
        ];
    }

}
