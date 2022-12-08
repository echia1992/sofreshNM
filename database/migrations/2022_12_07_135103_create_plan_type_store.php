<?php

use App\Models\Plan;
use App\Models\PlanType;
use App\Models\Store;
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
        Schema::create('plan_type_store', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Store::class)->constrained();
            $table->foreignIdFor(Plan::class)->constrained();
            $table->foreignIdFor(PlanType::class)->constrained();
            $table->boolean('is_active')->index()->default(true);
            $table->json('duration')->json()->nullable();
            $table->foreignId('assigned_by')->constrained('users');
            $table->json('image')->nullable();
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
        Schema::dropIfExists('plan_type_store');
    }
};
