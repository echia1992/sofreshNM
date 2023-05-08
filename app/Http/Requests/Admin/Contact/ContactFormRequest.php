<?php

namespace App\Http\Requests\Admin\Contact;

use Illuminate\Foundation\Http\FormRequest;

class ContactFormRequest extends FormRequest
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
            'social_media_address' => ['bail', 'required'],
            'main_address' => ['bail', 'required'],
            'main_phone' => ['bail', 'required'],
            'contact_us_email_address' => ['bail', 'required', 'email:filter'],
            'inquiry_email_address' => ['bail', 'required', 'email:filter'],
            'is_active' => ['bail', 'required'],
        ];
    }
}
