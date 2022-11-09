<?php

use App\Models\Cart;
use App\Models\MealPlan;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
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
        Schema::create('check_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Store::class)->constrained();
            $table->json('carts_id');
            $table->decimal('total_amount', 10, 2);
            $table->enum('delivery_type', ['pickup', 'order'])->index();
            $table->string('delivery_fee')->nullable();
            $table->enum('payment_status', ['unpaid', 'paid'])->index()->default('unpaid');
            $table->enum('order_status', [
                'order_placed', 'order_in_progress', 'shipped', 'out_for_delivery', 'delivered'])
                ->default('order_Placed')->nullable();
            $table->string('reference')->unique();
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
        Schema::dropIfExists('check_outs');
    }
};
