<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAutoCancellationReminderSentColumnToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
            ALTER TABLE bookings
            CHANGE COLUMN `auto-cancellation-reminder_sent` `auto_cancellation_reminder_sent` BOOLEAN NOT NULL DEFAULT FALSE
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            ALTER TABLE bookings
            CHANGE COLUMN `auto_cancellation_reminder_sent` `auto-cancellation-reminder_sent` BOOLEAN NOT NULL DEFAULT FALSE
        ");
    }
}
