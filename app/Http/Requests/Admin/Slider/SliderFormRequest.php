<?php

namespace App\Http\Requests\Admin\Slider;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SliderFormRequest extends FormRequest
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
            'type' => ['bail', 'required', Rule::in(['image', 'video'])],
            'image' => ['bail', 'array', Rule::requiredIf(request()->input('type') == 'image')],
            'text_on_image' => ['bail', 'nullable', 'string'],
            'video' => ['bail', Rule::requiredIf(request()->input('type') == 'video')],
            'is_active' => [
                'bail',
                'required',
                Rule::unique('sliders')->where(fn ($query) => $query->where('is_active', true)),
            ],
        ];
    }

    public function messages()
    {
        return [
            'is_active.unique' => 'There is an existing active slider',
        ];
    }
}
