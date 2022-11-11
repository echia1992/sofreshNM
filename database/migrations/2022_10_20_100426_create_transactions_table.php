<?php

use App\Models\CheckOut;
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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(CheckOut::class)->constrained();
            $table->string('transaction_id')->nullable();
            $table->string('reference')->nullable()->index();
            $table->decimal('amount', 8, 2);
            $table->json('customer')->nullable();
            $table->enum('status', ['pending', 'failed', 'successful'])->nullable()->index();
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
        Schema::dropIfExists('transactions');
    }
};
