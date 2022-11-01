<?php

namespace App\Http\Requests\MealPlan;

use App\Models\MealPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMealPlanToStore extends FormRequest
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
            'is_active' => ['bail', 'required', Rule::in([false, true])],
            "meal_plan_type_id" => ['bail', 'required', 'integer', 'exists:meal_plan_types,id'],
            "price" => ['bail', 'required', 'numeric'],
            "discount" => ['bail', 'nullable', 'numeric'],
            'quantity' => ['bail', 'required', 'numeric'],
            "store_id" => ['bail', Rule::requiredIf(auth()->user()->role == 'admin'), 'exists:stores,id'],
            "free_delivery" => ["bail", "nullable", Rule::in([false, true])],
            "image" => ['bail', 'nullable', 'array']
        ];
    }
    
}
