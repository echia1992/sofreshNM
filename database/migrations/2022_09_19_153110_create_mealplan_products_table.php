<?php

use App\Models\MealPlan;
use App\Models\MealPlanType;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mealplan_product', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(MealPlanType::class)->constrained();
            $table->foreignIdFor(MealPlan::class)->constrained();
            $table->foreignIdFor(Product::class)->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mealplan_product');
    }
};
