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
        $store_id = $this->store->id ?? '';

        return [
            'name' =>['bail', 'required', 'unique:stores,name,'.$store_id, 'max:256'],
            'email' =>['bail', 'required', 'email:filter', 'unique:stores,email,'.$store_id, 'max:256'],
            'phone_no' =>['bail', 'required', 'unique:stores,phone_no,'.$store_id, 'digits:11'],
            'image' => ['bail', 'required'],
            'store_map_url' => ['bail', 'nullable', 'url'],
            'sub_admin' => ['bail', 'nullable', 'exists:users,id', 'integer', new CheckSubAdmin, 'unique:stores,sub_admin,'.$store_id],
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
