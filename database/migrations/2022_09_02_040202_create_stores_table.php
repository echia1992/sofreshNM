<?php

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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name', 256)->unique();
            $table->string('email', 256)->unique();
            $table->string('phone_no')->unique();
            $table->string('image');
            $table->string('slug')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('sub_admin')->nullable()->constrained('users');
            $table->string('store_map_url');
            // $table->string('longitude');
            // $table->string('latitude');
            $table->json('meta')->nullable();    
            $table->timestamp('deleted_at')->nullable();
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
        Schema::dropIfExists('stores');
    }
};
