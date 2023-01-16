<?php

namespace App\Http\Requests\Admin\Plan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlanTypeFormRequest extends FormRequest
{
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
        $plan_type_id = $this->plan_type->id ?? '';

        return [
            "plan_id" => ['bail', 'required', 'exists:plans,id'],
            "name" => ['bail', 'required', 'unique:plan_types,name,'.$plan_type_id],
            "description" => ['bail', 'nullable'],
            "image" => ['bail', 'nullable', 'array'],
            "discount" => ['bail', 'numeric'],
            "duration" => ["bail", 'required', 'array'],
            "duration.*.days" => ['bail', 'required', 'numeric'],
            "duration.*.price" => ['bail', 'required', 'numeric'],
            "duration.*.pdf_url" => ['bail', 'required'],
            "is_active" => ['bail', 'nullable', Rule::in([true, false])],
            "meta" => ['bail', 'nullable', 'array'],
        ];
    }
}
