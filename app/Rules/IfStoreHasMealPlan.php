<?php

namespace App\Rules;

use App\Models\MealPlanStore;
use App\Models\PlanTypeStore;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Support\Facades\Log;

class IfStoreHasMealPlan implements InvokableRule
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
        $carts = request()->cart;
        collect($carts)->each(function($item, $key) use($fail, $value){
            $items = (object)$item;
            $meal_plan_store = PlanTypeStore::where('store_id', $items->store_id)
                                            ->where('plan_type_id', $value)->first();
            if(is_null($meal_plan_store)){
                $fail("Store does not have this plan_type $value in store");
            }
        });
    }
}
