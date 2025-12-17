<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperienceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experience_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('experience_id')
                ->references('id')
                ->on('experiences')
                ->onDelete('cascade');

            $table->foreignUuid('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade');

            $table->unique(['experience_id', 'category_id']);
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
        Schema::dropIfExists('experience_categories');
    }
}
