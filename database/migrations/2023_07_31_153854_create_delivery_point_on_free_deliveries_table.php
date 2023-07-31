<?php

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
        Schema::create('delivery_point_on_free_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('free_delivery_id')->nullable()->constrained('free_deliveries', 'id')->cascadeOnDelete();
            $table->foreignId('delivery_point_id')->nullable()->constrained('delivery_points', 'id')->cascadeOnDelete();
            $table->boolean('is_active')->default(false);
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
        Schema::dropIfExists('delivery_point_on_free_deliveries');
    }
};
