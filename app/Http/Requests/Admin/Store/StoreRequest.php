<?php

namespace App\Http\Requests\Admin\Store;

use App\Rules\CheckSubAdmin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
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
            'store_name' => [
                'bail',
                'required',
                Rule::unique('stores', 'name')->ignore($this->store?->id),
                'max:256',
            ],
            'email' => [
                'bail',
                'required',
                'email:filter',
                Rule::unique('stores', 'email')->ignore($this->store?->id),
                'max:256',
            ],
            'phone_no' => [
                'bail',
                'required',
                Rule::unique('stores', 'phone_no')->ignore($this->store?->id),
                'digits:11',
            ],
            'image' => ['bail', 'required'],
            'store_map_url' => ['bail', 'nullable', 'url'],
            'sub_admin' => [
                'bail',
                'nullable',
                'exists:users,id',
                'integer',
                new CheckSubAdmin,
                Rule::unique('stores', 'sub_admin')->ignore($this->store?->id),
            ],
            'delivery_status' => [
                'bail',
                'required',
                'boolean',
            ],
            'store_map_url' => [
                'bail',
                'required',
                'url',
            ],
            'address' => [
                'bail',
                'nullable'
            ]
            // 'longitude' => ['bail', 'required'],
            // 'latitude' => ['bail', 'required']
        ];
    }

    public function messages() {
        return [
            'sub_admin.unique' => 'This subadmin has been assigned to a store',
        ];
    }
}
