<?php

namespace App\Rules;

use App\Models\ProductStore;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class IfStoreHasProduct implements InvokableRule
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
            $product_store = ProductStore::where('store_id', $items->store_id)
                                            ->where('product_id', $value)->first();
            if(is_null($product_store)){
                $fail("Store does not this product-id $value in store");
            }
        });
    
    }
}
