<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ProductResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\GenericNamedResource;
use App\Models\Category;
use App\Models\ProductStore;
use Illuminate\Http\Request;

class StoreCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->validate([
            'store_id' => [
                'bail',
                'required',
                'exists:stores,id'
            ]
        ]);
        $categories = ProductStore::select(['category_id'])->with('category:id,name,slug')
            ->where('store_id', $request->store_id)
            ->distinct()
            ->get();
        return $categories;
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
    public function show(Request $request, Category $store_category)
    {
        $request->validate([
            'store_id' => [
                'bail',
                'required',
                'exists:stores,id'
            ]
        ]);

        $store_products = ProductStore::with('product')
            ->where('category_id', $store_category->id)
            ->where('store_id', $request->store_id)
            ->where('is_active', true)
            ->get()
            ->map(function($store_product){
                return [
                    "product_id" => $store_product->product->id,
                    "name" => $store_product->product->name,
                    "store_id" => $store_product->store_id,
                    "description" => $store_product->product->description,
                    "image" => $store_product->product->image,
                    "price" => $store_product->product->price,
                    "discount" => $store_product->product->discount
                ];
            });
        return $store_products;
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
