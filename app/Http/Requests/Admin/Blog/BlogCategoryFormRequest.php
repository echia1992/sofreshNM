<?php

namespace App\Http\Requests\Admin\Blog;

use Illuminate\Foundation\Http\FormRequest;

class BlogCategoryFormRequest extends FormRequest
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
            'name' => ['bail', 'required'],
            'images' => ['bail', 'nullable', 'array'],
            'description' => ['bail', 'nullable'],
            'is_active' => ['bail', 'nullable', 'boolean'],
            'meta' => ['bail', 'nullable', 'array'],
        ];
    }
}
