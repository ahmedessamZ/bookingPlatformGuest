<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperiencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->uuid('id')->primary();


            $table->string('category', 100);
            $table->string('guest_space_title', 100);
            $table->string('title_ar')->unique();
            $table->string('slug_ar')->unique()->index();
            $table->text('description_ar')->nullable();

            $table->boolean('bring_status')->default(false);
            $table->string('bring_describe')->nullable();

            $table->integer('min_guests');
            $table->integer('max_guests');


            $table->tinyInteger('many_gentlemen')->default(0);
            $table->tinyInteger('many_ladies')->default(0);
            $table->tinyInteger('many_child')->default(0);

            $table->decimal('price', 7, 2);
            $table->decimal('price_after', 7, 2);

            $table->enum('gender_only', ['male', 'female', null])->nullable();
            $table->boolean('host_children')->nullable();

            $table->text('special_requests')->nullable();
            $table->text('special_requests_ar')->nullable();

            $table->time('start_time');
            $table->time('end_time');

            $table->boolean('all_months')->default(true);
            $table->string('which_months')->nullable();

            $table->boolean('all_days')->default(true);
            $table->string('which_days')->nullable();


            $table->integer('notice_period_cancellation')->nullable();

            $table->string('full_address', 120)->nullable();
            $table->decimal('long', 10, 7);
            $table->decimal('lat', 10, 7);

            $table->boolean('status')->default(true);


            $table->uuid('city_id')->nullable();
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');

            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');


            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('experiences');
    }
}
