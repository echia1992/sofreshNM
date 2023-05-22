<?php

use App\Models\Extra;
use App\Models\OrderDetails;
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
        Schema::create('order_detail_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(OrderDetails::class)
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignIdFor(Extra::class)->constrained();
            $table->decimal('extra_cost', 8, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('total_amount', 8, 2)->default(0);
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
        Schema::dropIfExists('order_detail_extras');
    }
};
