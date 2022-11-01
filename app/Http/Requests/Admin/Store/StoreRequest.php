<?php

namespace App\Http\Requests\Admin\Store;

use App\Rules\CheckSubAdmin;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'name' =>['bail', 'required', 'unique:stores,name', 'max:256'],
            'email' =>['bail', 'required', 'email:filter', 'unique:stores,email', 'max:256'],
            'phone_no' =>['bail', 'required', 'unique:stores,phone_no', 'digits:11'],
            'image' => ['bail', 'required'],
            'store_map_url' => ['bail', 'nullable', 'url'],
            'sub_admin' => ['bail', 'nullable', 'exists:users,id', 'integer', new CheckSubAdmin, 'unique:stores,sub_admin'],
            'longitude' => ['bail', 'required'],
            'latitude' => ['bail', 'required'] 
        ];
    }

    function messages(){
        return [
            'sub_admin.unique' => "This subadmin has been assigned to a store"
        ];
    }
}
