<?php

namespace App\Http\Requests\Admin\Sticker;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddStickerRequest extends FormRequest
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
        return [
            "name" => ['bail', 'required'],
            "description" => ['bail', 'required'],
            "is_active" => ['bail', 
                            'required', 
                            Rule::in([true, false]),
                            Rule::unique('stickers')->where(fn ($query) => $query->where('is_active', true))
            ]
        ];
    }

    function messages(){
        return [
            'is_active.unique' => 'There is an existing active sticker'
        ];
    }
}
