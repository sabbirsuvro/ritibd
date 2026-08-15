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
        Schema::create('web_section_publishes', function (Blueprint $table) {
            $table->id();
            $table->enum('hero_section', [
                'sidebar_with_banner',
                'only_banner',
                'banner_with_2_ads'
            ])->default('only_banner');

            $table->boolean('category_show_home')->default(false);
            $table->boolean('hotdeal_show_home')->default(false);
            $table->boolean('review_show_home')->default(false);
            $table->boolean('mobilenav_show_home')->default(false);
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
        Schema::dropIfExists('web_section_publishes');
    }
};
