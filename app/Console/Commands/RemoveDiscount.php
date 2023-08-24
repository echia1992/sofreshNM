<?php

namespace App\Console\Commands;

use App\Models\Discount;
use App\Services\Admin\SettingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RemoveDiscount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove-discount';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove active discount from product and plan type at the time specified in the discounts table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(SettingService $settingService) {
        $check_active_discount_for_product = Discount::where('type', Discount::PRODUCT)
            ->where('is_active', true)
            ->whereDay('end_date', '<=', now())
            ->first();

        $check_active_discount_for_plan_type = Discount::where('type', Discount::PLAN_TYPE)
            ->where('is_active', true)
            ->whereDay('end_date', '<=', now())
            ->first();

        $check_active_discount_for_selected_products = Discount::where('type', Discount::SELECTION)
            ->where('is_active', true)
            ->whereDay('end_date', '<=', now())
            ->first();

        Log::info($check_active_discount_for_selected_products?->productOnDiscounts);

        if (is_null($check_active_discount_for_product)
        && is_null($check_active_discount_for_plan_type)) {
            Log::info('no discount found for product and plan type');

            return;
        }

        if (! is_null($check_active_discount_for_product)) {
            //set discount to 0 and remove discount in all products
            $settingService->addDiscountToAllProduct(0);
            $check_active_discount_for_product->update([
                'is_active' => false
            ]);
        }

        if (! is_null($check_active_discount_for_plan_type)) {
            //set discount to 0 and remove discount in all plan tpe
            $settingService->addDiscountToAllPlanType(0);
            $check_active_discount_for_plan_type->update([
                'is_active' => false
            ]);
        }
    }
}
