<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('b2b_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_type');
            $table->string('request_slug');
            $table->string('full_name');
            $table->string('email');
            $table->string('number');
            $table->dateTime('date');
            $table->text('requirements')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('b2b_requests');
    }
};
