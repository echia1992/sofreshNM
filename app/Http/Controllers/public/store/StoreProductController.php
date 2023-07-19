<?php

namespace App\Http\Controllers\public\store;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubAdmin\ProductResource;
use App\Models\ProductStore;
use App\Models\Store;
use Illuminate\Http\Request;

class StoreProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Store $store)
    {
        $products = ProductStore::with(['product', 'category'])
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->get()
            ->map(function($store_product){
                return [
                    "id" => $store_product->product->id,
                    "name" => $store_product->product->name,
                    "slug" => $store_product->product->slug,
                    "description" => $store_product->product->description,
                    "image" => $store_product->product->image,
                    "price" => $store_product->product->price,
                    "discount" => $store_product->product->discount,
                    "categories" => [$store_product->category]
                ];
            });
        return $products;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
