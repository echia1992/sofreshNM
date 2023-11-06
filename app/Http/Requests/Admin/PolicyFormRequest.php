<?php

namespace App\Http\Requests\Admin;

use App\Enums\PolicyTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class PolicyFormRequest extends FormRequest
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
            'type' => ['bail', 'required', Rule::unique('policies')->ignore($this->policy?->id)],
            'sections' => ['bail', 'required', 'array'],
            'sections.*.title' => ['bail', 'required', 'string'],
            'sections.*.content' => ['bail', 'required', 'string'],
        ];
    }
}
