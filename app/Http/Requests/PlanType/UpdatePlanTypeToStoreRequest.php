<?php

namespace App\Http\Requests\PlanType;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanTypeToStoreRequest extends FormRequest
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
            'is_active' => ['bail', 'nullable', Rule::in([false, true])],
            'duration' => ['bail', 'required', 'array'],
            'store_id' => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:stores,id'],
            'free_delivery' => ['bail', 'nullable', Rule::in([false, true])],
            'image' => ['bail', 'nullable', 'array'],
        ];
    }
}
