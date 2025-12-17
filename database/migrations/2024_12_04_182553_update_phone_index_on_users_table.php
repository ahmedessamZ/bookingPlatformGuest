<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePhoneIndexOnUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove the unique index on the email column
            $table->dropUnique(['phone']);
            // Add a composite unique index for email and deleted_at
            $table->unique(['phone', 'deleted_at'], 'users_phone_deleted_at_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove the composite unique index
            $table->dropUnique('users_phone_deleted_at_unique');
            // Re-add the unique index on email
            $table->unique('phone');
        });
    }
}
