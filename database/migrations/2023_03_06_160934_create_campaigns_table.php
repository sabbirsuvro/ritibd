<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            // Banner
            $table->string('banner')->nullable();

            // Images
            $table->string('image_one')->nullable();
            $table->string('image_two')->nullable();
            $table->string('image_three')->nullable();

            // YouTube
            $table->string('video')->nullable();

            // Countdown
            $table->timestamp('deadline')->nullable();

            // Descriptions
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Reviews
            $table->text('review')->nullable();

            // Extra Content
            $table->string('top_title_1')->nullable();
            $table->string('top_title_2')->nullable();

            $table->string('heading_1')->nullable();
            $table->string('feature_1')->nullable();
            $table->string('feature_2')->nullable();

            $table->string('heading_2')->nullable();
            $table->string('heading_3')->nullable();
            $table->string('heading_4')->nullable();

            $table->text('note')->nullable();
            $table->text('billing_details')->nullable();

            $table->boolean('status')->default(true);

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
        Schema::dropIfExists('campaigns');
    }
};
