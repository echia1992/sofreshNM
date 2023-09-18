<?php

namespace App\Http\Requests\User;

use App\Models\PlanType;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewRequest extends FormRequest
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
            'product_id' => ['bail', 'nullable', Rule::exists(Product::class, 'id')],
            'plan_type_id' => ['bail', 'nullable', Rule::exists(PlanType::class, 'id')],
            'store_id' => ['bail', 'nullable', Rule::exists(Store::class, 'id')],
            'comment' => ['bail', 'string', 'required'],
            'star_no' => ['bail', 'numeric', 'nullable']
        ];
    }

    function messages()
    {
        return [
            'product_id.exists' => 'The product does not exists',
            'plan_type_id.exists' => 'The Plan does not exists',
            'store_id.exists' => 'The store does not exists',
        ];
    }
}
