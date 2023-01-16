<?php

namespace App\Http\Requests\Admin\Store;

use App\Models\Store;
use App\Rules\CheckSubAdmin;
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
        return [
            'name' =>['bail', 'required', Rule::unique('stores')->ignore($this->store->id), 'max:256'],
            'email' =>['bail', 'required', 'email:filter', Rule::unique('stores')->ignore($this->store->id), 'max:256'],
            'phone_no' =>['bail', 'required', Rule::unique('stores')->ignore($this->store->id), 'digits:11'],
            'image' => ['bail', 'required'],
            'sub_admin' => ['bail', 'nullable', 'exists:users,id', 'integer', new CheckSubAdmin,  Rule::unique('stores')->ignore($this->store->id)],
            'longitude' => ['bail', 'nullable'],
            'latitude' => ['bail', 'nullable'] 
        ];
    }
}
