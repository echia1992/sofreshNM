<?php

namespace App\Http\Requests\Admin\Plan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanFormRequest extends FormRequest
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
        $plan_id = $this->plan->id ?? '';

        return [
            'name' => [
                'bail',
                'required',
                Rule::unique('plans', 'name')->ignore($this->plan?->id), ],
            'email' => ['bail', 'required', 'email:filter'],
            'description' => ['bail', 'nullable'],
            'image' => ['bail', 'nullable', 'array'],
            'is_active' => ['bail', 'nullable', Rule::in([true, false])],
            'meta' => ['bail', 'nullable', 'array'],
        ];
    }
}
