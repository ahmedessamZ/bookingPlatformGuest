<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('experiences', function (Blueprint $table) {

            $table->string('category', 100)->nullable()->change();
            $table->string('guest_space_title', 100)->nullable()->change();
            $table->string('category', 100)->nullable()->change();

            $table->integer('min_guests')->nullable()->change();
            $table->integer('max_guests')->nullable()->change();


            $table->decimal('price', 7, 2)->nullable()->change();
            $table->decimal('price_after', 7, 2)->nullable()->change();


            $table->time('start_time')->nullable()->change();
            $table->time('end_time')->nullable()->change();



            $table->decimal('long', 10, 7)->nullable()->change();
            $table->decimal('lat', 10, 7)->nullable()->change();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experience', function (Blueprint $table) {
            $table->string('category', 100)->change();
            $table->string('guest_space_title', 100)->change();
            $table->string('category', 100)->change();
            $table->integer('min_guests')->change();
            $table->integer('max_guests')->change();
            $table->decimal('price', 7, 2)->change();
            $table->decimal('price_after', 7, 2)->change();
            $table->time('start_time')->change();
            $table->time('end_time')->change();
            $table->decimal('long', 10, 7)->change();
            $table->decimal('lat', 10, 7)->change();
        });
    }
};
