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
        Schema::create('auto_order_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');

            $table->string('name')->default('N/A');
            $table->string('phone')->default('N/A');
            $table->text('address')->default('N/A');

            $table->json('products')->nullable(); // multiple product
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
        Schema::dropIfExists('auto_order_sessions');
    }
};
