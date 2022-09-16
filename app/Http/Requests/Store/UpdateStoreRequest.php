<?php

namespace App\Http\Requests\Store;

use App\Models\Store;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UpdateStoreRequest extends FormRequest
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
        Log::info($this->store);
        return [
            'name' =>['bail', 'required', Rule::unique('users')->ignore($request->input('name')), 'max:256'],
            'email' =>['bail', 'required', 'email', Rule::unique('users')->ignore($request->input('email')), 'max:256'],
            'phone_no' =>['bail', 'required', Rule::unique('users')->ignore($request->input('phone_no')), 'digits:11'],
            'image_location' => ['bail', 'required'],
            'store_map_url' => ['bail', 'required', 'url'],
            'sub_admin' => ['bail', 'nullable', 'exists:users,id', Rule::unique('stores')->ignore($request->input('sub_admin'))],
            'longitude' => ['bail', 'nullable'],
            'latitude' => ['bail', 'nullable'] 
        ];
    }
}
