<?php

namespace App\Rules;

use App\Models\Discount;
use Illuminate\Contracts\Validation\InvokableRule;

class IsActiveRule implements InvokableRule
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
        if(request()->applied_to === Discount::PRODUCT){
            $discount = Discount::where('is_active', true)
                ->where('applied_to', Discount::PRODUCT)->exists();
            if($discount)
                $fail('You have an active discount applied to all products');
        }
        if(request()->isMethod('post')) {
            if(request()->applied_to === Discount::PLAN_TYPE){
                $discount = Discount::where('is_active', true)
                    ->where('applied_to', Discount::PLAN_TYPE)->exists();
                if($discount)
                    $fail('You have an active discount applied to all plans');
            }
        }
    }
}
