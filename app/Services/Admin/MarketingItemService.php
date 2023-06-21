<?php

namespace App\Services\Admin;

use App\Models\MarketingItem;

class MarketingItemService {

    private $marketingItem;

    function __construct(
        MarketingItem $marketingItem
    )
    {
        $this->marketingItem = $marketingItem;
    }

    function store($request){
        return $this->marketingItem->create($request->validated());
    }


}