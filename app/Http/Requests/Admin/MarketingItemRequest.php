<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class MarketingItemRequest extends FormRequest
{
    protected $stopOnFirstFailire = true;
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
            'name' => ['bail', 'required', 'string'],
            'caption' => ['bail', 'required', 'string'],
            'link' => ['bail', 'required', 'url'],
            'image' => ['bail', 'required', 'url'],
            'is_active' => ['bail', 'required', 'boolean'],
            'meta' => ['bail', 'nullable', 'array']
        ];
    }
}
