<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string("first_name")->nullable();
            $table->string("last_name")->nullable();
            $table->string("password")->nullable();
            $table->string("email")->unique()->nullable();
            $table->string("phone")->unique()->nullable();
            $table->string('activation')->nullable();
            $table->integer("type")->default(0);

            $table->string("password_reset_code")->nullable();
            $table->string("temp_email_code")->nullable();
            $table->string("temp_phone_code")->nullable();
            $table->string("social_type")->nullable();
            $table->string("social_id")->nullable();
            $table->string("language")->nullable();

            $table->integer('gender')->nullable();
            $table->date('birth_date')->nullable();

            $table->string('c_code', 10)->nullable();

            $table->string('picture')->nullable();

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
        Schema::dropIfExists('users');
    }
}
