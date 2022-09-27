<?php

namespace App\Rules;

use App\Constants\Constants;
use App\Models\User;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Support\Facades\Auth;

class CheckSubAdmin implements InvokableRule
{
    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function __invoke($attribute, $value, $fail)
    {
        $user = User::where('id', $value)->first();
        if($user->role !== Constants::SUB_ADMIN){
            $fail('This user must be a subadmin.');
        }
    }
}
