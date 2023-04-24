<?php

namespace App\Services\BaseService;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class BaseService {

    private $category;
    private $product;
    private $extra;
    private $request;
    function __construct()
    {
        $this->category = new Category();
        $this->product = new Product();
        $this->extra = new Extra();
        $this->request = new Request();
    }


    function addProduct($data){
        try {
            $product = DB::transaction(function () use($data) {
               $this->product->create(
                    array_merge(
                        $data,
                        ["created_by" => Auth::id()]
                    )
                );
                $this->product->categories()->sync($data['category_id']);
                $this->request->whenFilled('store_id', function ($input) use($data) {
                    $this->product->stores()->sync([
                        $data['store_id']  => [
                            "is_active" => $data['is_active'] ?? true,
                            "price" => $data['price'],
                            "discount" => $data['discount'],
                            "assigned_by" => Auth::id(),
                            "quantity" => $data['quantity'],
                            "image" => $data['image']
                        ]
                    ]);
                });

                
                return $this->request->whenFilled('extra_id', function () use($data) {
                    $this->product->extras()->syncWithPivotValues($data['extra_id'], ['assigned_by' => Auth::id()]);
                });
            });
            return $product;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addExtra($data)
    {
        try {
                $this->extra = $this->extra->create(
                    array_merge(
                        $data,
                        ["created_by" => Auth::id()]
                    )
                );
                
            return $this->extra;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllCategories($request){
        try {
            return $this->category->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllProducts($request){
        try {
            return $this->product->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}