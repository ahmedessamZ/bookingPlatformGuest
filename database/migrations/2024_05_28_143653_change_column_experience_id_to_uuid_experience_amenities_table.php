<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnExperienceIdToUuidExperienceAmenitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('experience_amenities', function (Blueprint $table) {
            $table->uuid('experience_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('experience_amenities', function (Blueprint $table) {
            $table->unsignedBigInteger('experience_id')->change();
        });
    }
}
