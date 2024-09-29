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
        return (new FastExcel($type))->download("exports.csv");
    }

    function exportProduct(){
        $products = Product::select(["name", "image", "price", "is_active"])->latest()->get()->map(function($product){
            return [
                "name" => $product->name,
                "image" => is_array($product->image) ? implode(", ", array_values($product->image[0])) : $product->image,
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
        $plan_types =  PlanType::select(["plan_id", "name", "image", "duration", "is_active"])->with(['plan:id,name'])->latest()
        ->get()->map(function($plan_type){
            $price = collect($plan_type->duration)->map(fn($duration) => $duration['price']);
            $days = collect($plan_type->duration)->map(fn($duration) => $duration['days']);
            return [
                "name" => $plan_type->name,
                "plan_name" => $plan_type->plan->name,
                "image" => implode(", ", $plan_type->image),
                "price_range" => implode("-", $price->toArray()),
                "duration" => implode("-", $days->toArray()),
                "status" => $plan_type->is_active
            ];
        });

        return $this->export($plan_types);

    }

    function exportOrder(){
        $orders = Order::select(["user_id", "delivery_fee", "delivery_type", "total_amount", "order_status"])
        ->with('user:id,name,email')->latest()->get()->map(function($order){
            return [
                "customer_name" => $order->user->name,
                "customer_email" => $order->user->email,
                "delivery_type" => $order->delivery_type,
                "delivery_fee" => $order->delivery_fee,
                "total_amount" => $order->total_amount,
                "order_status" => $order->order_status
            ];
        });
        return $this->export($orders);
    }

    function exportDeliveryPoint(){
        $delivery_points = DeliveryPoint::select(["name", "longitude", "latitude", "price", "is_active"])->latest()->get();
        return $this->export($delivery_points);


    }

}
