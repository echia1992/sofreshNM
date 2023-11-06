<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsFormRequest extends FormRequest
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
            'main_content' => ['bail', 'string', 'required'],
            'sections' => ['bail', 'array', 'required'],
            'sections.*.title' => ['bail', 'nullable'],
            'sections.*.content' => ['bail', 'nullable'],
            'sections.*.images' => ['bail', 'nullable', 'array', 'url']
        ];
    }
}
