<?php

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
        Schema::create('product_store', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Store::class)->constrained();
            $table->foreignIdFor(Product::class)->constrained();
            $table->boolean('is_active')->index()->default(false);
            $table->decimal('price', 8, 2);
            $table->integer('quantity')->default(0);
            $table->decimal('discount', 8, 2)->nullable();
            $table->boolean('free_delivery')->default(false);
            $table->foreignId('assigned_by')->constrained('users');
            $table->json('image')->nullable();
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
        Schema::dropIfExists('store_product');
    }
};
