<?php

namespace App\Http\Requests\MealPlan;

use App\Models\MealPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MealPlanFormRequest extends FormRequest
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
    public function rules(Request $request)
    {
        return [
            "name" => ['bail','required', Rule::unique('meal_plans')->ignore($request->input('name'), 'name')],
            "meal_plan_type_id" => ['bail', 'required', 'integer', 'exists:meal_plan_types,id'],
            "description" => ['bail', 'required'],
            "price" => ['bail', 'required'],
            "image" => ['bail', 'array'],
            "status" => ['bail', 'nullable', 'boolean'],
            "products_id" => ['bail', 'required', 'array', 'exists:products,id']
        ];
    }


    function messages()
    {
        return [
            'products_id.exists' => "One of the  selected products does not exists"
        ];
    }
}
