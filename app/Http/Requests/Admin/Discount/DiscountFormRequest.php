<?php

namespace App\Http\Requests\Admin\Discount;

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
            "store_id" => ['bail', 'nullable', 'exists:stores,id'],
            "type" => ['bail', 'required', Rule::in(['product', 'plan'])],
            "percentage" => ['bail', 'required'],
            "from" => ['bail', 'required', 'date'],
            "to" => ['bail', 'required', 'date'],
            "is_active" => [
                'bail', 
                'required', 
                Rule::in([true, false]),
                Rule::unique('discounts')->where(function($query){
                    $query->where('type', request()->input('type'))
                        ->where('is_active', true);
                 
                })
            ]
        ];
    }


    function messages(){
        return [
            "is_active.unique" => 'There is active discount for this type'
        ];
    }
}
