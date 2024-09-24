<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarketingItemRequest;
use App\Http\Resources\Admin\MarketingItemResource;
use App\Models\MarketingItem;
use App\Services\Admin\MarketingItemService;
use Illuminate\Http\Request;

class MarketingItemController extends Controller
{
    private $marketingItemService;

    function __construct(MarketingItemService $marketingItemService)
    {
        $this->marketingItemService = $marketingItemService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return MarketingItemResource::collection(MarketingItem::paginateData($request));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MarketingItemRequest $request)
    {
        $marketingItem = $this->marketingItemService->store($request);
        return MarketingItemResource::make($marketingItem);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(MarketingItem $marketingItem)
    {
        return MarketingItemResource::make($marketingItem);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MarketingItemRequest $request, MarketingItem $marketingItem)
    {
        return MarketingItemResource::make(tap($marketingItem)->update($request->validated()));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(MarketingItem $marketingItem)
    {
        //
    }
}
