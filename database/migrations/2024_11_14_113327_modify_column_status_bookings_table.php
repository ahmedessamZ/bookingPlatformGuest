<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyColumnStatusBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE `bookings` MODIFY COLUMN `status` ENUM('accepted', 'rejected', 'pending', 'cancel', 'paid', 'new', 'completed') DEFAULT 'pending'");
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE `bookings` MODIFY COLUMN `status` ENUM('accepted', 'rejected', 'pending', 'cancel', 'paid') DEFAULT 'pending'");
    }
}
