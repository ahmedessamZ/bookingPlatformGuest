<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('type');
            $table->text('meta_title');
            $table->text('meta_title_ar');
            $table->text('meta_desc');
            $table->text('meta_desc_ar');
            $table->text('meta_key');
            $table->text('html_code');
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
        Schema::dropIfExists('seos');
    }
}
