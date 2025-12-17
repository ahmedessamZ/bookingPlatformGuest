<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperienceGalleriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experience_galleries', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('experience_id');
            $table->foreign('experience_id')->references('id')->on('experiences');

            $table->string('medium_url');
            $table->string('large_url');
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
        Schema::dropIfExists('experience_galleries');
    }
}
