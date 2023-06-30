<?php

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryFormRequest extends FormRequest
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
            'name' => [
                'bail',
                'required',
                Rule::unique('categories', 'name')->ignore($this->category?->id),
            ],
            'description' => ['bail', 'required'],
            'image' => ['bail', 'required', 'url'],
            'minimum_price' => ['bail', 'required', 'numeric'],
            'is_active' => ['bail', 'nullable', 'boolean']
        ];
    }
}
