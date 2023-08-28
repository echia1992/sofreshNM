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
    public function authorize() {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules() {
        return [
            'title' => ['bail', 'required', 'string'],
            'description' => ['bail', 'nullable', 'string'],
            'delivery_point_ids' => ['bail', 'required', 'array'],
            'delivery_point_ids.*' => ['bail', 'required', Rule::exists('delivery_points', 'id')],
            'is_active' => ['bail', 'required',
                Rule::in([true, false]),
                Rule::unique('delivery_point_on_free_deliveries')->where(function ($query) {
                    $query->where('delivery_point_id', request()->input('delivery_point_id'))
                        ->where('is_active', true);
                }),

            ],
            'start_date' => ['bail', 'required', 'date', 'after_or_equal:'.now()->format('Y-m-d')],
            'end_date' => ['bail', 'required', 'date', 'after_or_equal:start_date'],

        ];
    }

    public function messages() {
        return[
            'is_active.unique' => 'There is an existing active free delivery',
        ];
    }
}
