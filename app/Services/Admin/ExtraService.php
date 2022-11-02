<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\Extra;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ExtraService {

    protected $categories;
    protected $extra;
    protected $product;
    protected $request;

    public function __construct(Product $product, Extra $extra, Category $categories, Request $request)
    {
        $this->categories = $categories;
        $this->extra = $extra;
        $this->product = $product;
        $this->request = $request;

    }
    
    function addExtra($data)
    {
        try {
            DB::transaction(function () use($data) {
                $this->extra = $this->extra->create(
                    array_merge(
                        $data,
                        ["created_by" => Auth::id()]
                    )
                );
                $this->extra->categories()->sync($data['category_id']);
                $this->request->whenFilled('product_id', function ($input) use($data) {
                    $this->extra->products()->sync([
                        $data['product_id'] => [
                            'is_active' => $data['is_active'] ?? true,
                            'name' => $data['name'],
                            'price' => $data['price'],
                        ]
                    ]);
                });
            });
            return $this->extra;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getExtraByProduct($product, $status = null)
    {
        try {
            $extra = $product->extras()->get();
            return collect($extra)->where('pivot.is_active', (bool)$status)->all();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}