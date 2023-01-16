<?php

namespace App\Http\Requests\Admin\FreeDelivery;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FreeDeliveryFormRequest extends FormRequest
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
            "is_active" => ['bail', 'required', 
                            Rule::in([true, false]),
                            Rule::unique('free_deliveries')->where(function ($query) {
                                $query->where('store_id', request()->input('store_id'))
                                        ->where('is_active', true);
                            })

            ],
            "from" => ['bail', 'required', 'date'],
            "to" => ['bail', 'required', 'date']

        ];
    }

    function messages(){
        return[
            "is_active.unique" => "There is an existing active free delivery"
        ];
    }
}
