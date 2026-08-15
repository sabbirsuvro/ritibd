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
        Schema::create('webcolors', function (Blueprint $table) {
            $table->id();
            $table->string('frontend_main_color')->default('#C8B185');
            $table->string('frontend_secondary_color')->default('#5E1B2B');

            $table->string('backend_main_color')->default('#C8B185');
            $table->string('backend_secondary_color')->default('#5E1B2B');
            $table->string('backend_body_color')->default('#FFFFFF');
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
        Schema::dropIfExists('webcolors');
    }
};
