<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryPoint;
use App\Models\Order;
use App\Models\Plan;
use App\Models\PlanType;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Rap2hpoutre\FastExcel\FastExcel;

class ExportController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'type' => ['bail', 'required', Rule::in(["product", "order", "plan", "plan_type", "delivery_point"])]
        ]);

        if ($request->type == "product") {
            return $this->exportProduct();
        }

        if ($request->type == "plan") {
            return $this->exportPlan();
        }

        if ($request->type == "plan_type") {
            return $this->exportPlanType();
        }

        if ($request->type == "order") {
            return $this->exportOrder();
        }

        if ($request->type == "delivery_point") {
            return $this->exportDeliveryPoint();
        }

    }

    function export($type){
        return (new FastExcel($type))->download("$type.xlsx");
    }

    function exportProduct(){
        $products = Product::select(["name", "image", "price", "is_active"])->latest()->get()->map(function($product){
            return [
                "name" => $product->name,
                "image" => implode(", ", array_values($product->image[0])),
                "price" => $product->price,
                "status" => $product->is_active
            ];
        });
        return $this->export($products);
    }

    function exportPlan(){
        $plans = Plan::select(["name", "image", "email"])->withCount('planTypes')->latest()->get()->map(function($plan){
            return [
                "name" => $plan->name,
                "email" => $plan->email,
                "image" => implode(", ", $plan->image),
                "no_of_plan_type" => $plan->plan_types_count
            ];
        });
        return $this->export($plans);

    }

    function exportPlanType(){
        $plan_types = PlanType::select(["name", "image", "duration", "is_active"])->with('plan:id,name')->latest()->get();
        return $this->export($plan_types);

    }

    function order(){
        $orders = Order::select(["delivery_fee", "delivery_type", "total_amount", "order_status"])->with('user:id,name,email')->latest()->get();
        return $this->export($orders);
    }

    function deliveryPoint(){
        $delivery_points = DeliveryPoint::select(["name", "longitude", "latitude", "price", "is_active"])->latest()->get();
        return $this->export($delivery_points);


    }

}
