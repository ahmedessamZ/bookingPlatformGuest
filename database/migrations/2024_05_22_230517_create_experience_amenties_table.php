<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperienceAmentiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experience_amenities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('experience_id');
            $table->string('name_ar');
            $table->string('name_en');
            $table->integer('available_quantity')->default(1);
            $table->double('price')->default(0);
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
        Schema::dropIfExists('experience_amenities');
    }
}
