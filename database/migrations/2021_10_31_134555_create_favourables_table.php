<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavourablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favourables', function (Blueprint $table) {
            $table->increments('id');
            $table->uuid('user_id');
            $table->foreign("user_id")->references("id")
                    ->on("users")
                    ->onDelete("cascade");
            $table->uuid('experience_id');
            $table->foreign("experience_id")->references("id")
                    ->on("experiences")
                    ->onDelete("cascade");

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
        Schema::dropIfExists('favourables');
    }
}
