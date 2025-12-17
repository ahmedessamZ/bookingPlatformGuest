<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('booking_ref', 20)->nullable();
            $table->integer('many_gentlemen');
            $table->integer('many_ladies');
            $table->integer('many_children');

            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users');

            $table->uuid('experience_id');
            $table->foreign('experience_id')->references('id')->on('experiences');

            $table->decimal('total_price', 8, 2);
            $table->decimal('mc_gross', 8, 2);

            $table->boolean('is_rated')->default(0);
            $table->enum('status', ['accepted', 'rejected', 'pending', 'cancel', 'paid'])->default('pending');
            $table->string('rejection_reason')->nullable();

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
        Schema::dropIfExists('bookings');
    }
}
