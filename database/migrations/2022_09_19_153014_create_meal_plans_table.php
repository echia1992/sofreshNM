<?php

use App\Models\MealPlan;
use App\Models\MealPlanType;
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
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->index();
            $table->foreignIdFor(MealPlanType::class)->constrained();       
            $table->string('description')->nullable();
            $table->decimal('price', 8, 2);
            $table->json('image');
            $table->boolean('is_active')->index()->default(true);   
            $table->json('meta')->nullable();     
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
        Schema::dropIfExists('meal_plans');
    }
};
