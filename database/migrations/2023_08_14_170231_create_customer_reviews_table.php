<?php

use App\Enums\ReviewTypeEnum;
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
        Schema::create('customer_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id');
            $table->foreignId('product_id')->nullable()->constrained('products', 'id');
            $table->foreignId('plan_type_id')->nullable()->constrained('plan_types', 'id');
            $table->foreignId('store_id')->nullable()->constrained('stores', 'id');
            $table->longText('comment');
            $table->string('review_status')->default(ReviewTypeEnum::PENDING->value);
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
        Schema::dropIfExists('customer_reviews');
    }
};
