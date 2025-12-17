<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStayColumnsToExperiencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->boolean('is_full_day_enabled')->default(false);

            $table->integer('full_day_min_guests')->nullable()->default(0);
            $table->integer('full_day_max_guests')->nullable()->default(0);
            $table->double('full_day_price')->nullable()->default(0);
            $table->double('full_day_price_after')->nullable()->default(0);

            $table->boolean('full_day_allow_special_price')->nullable()->default(false);
            $table->double('full_day_special_price')->nullable()->default(0);
            $table->double('full_day_special_price_after')->nullable()->default(0);
            $table->json('full_day_days_selected')->nullable();

            $table->time('full_day_check_in_time')->nullable();

            $table->boolean('is_day_use_enabled')->nullable()->default(true);
            $table->boolean('day_use_allow_special_price')->nullable()->default(false);
            $table->double('day_use_special_price')->nullable()->default(0);
            $table->double('day_use_special_price_after')->nullable()->default(0);
            $table->json('day_use_days_selected')->nullable();
            $table->time('start_time')->nullable()->change();
            $table->time('end_time')->nullable()->change();
            $table->decimal('price')->nullable()->change();
            $table->decimal('price_after')->nullable()->change();
            $table->integer('min_guests')->nullable()->change();
            $table->integer('max_guests')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn('is_day_use_enabled');
            $table->dropColumn('is_full_day_enabled');

            $table->dropColumn('full_day_min_guests');
            $table->dropColumn('full_day_max_guests');
            $table->dropColumn('full_day_price');
            $table->dropColumn('full_day_price_after');

            $table->dropColumn('day_use_allow_special_price');
            $table->dropColumn('day_use_special_price');
            $table->dropColumn('day_use_special_price_after');
            $table->dropColumn('day_use_special_price_days');

            $table->dropColumn('full_day_allow_special_price');
            $table->dropColumn('full_day_special_price');
            $table->dropColumn('full_day_special_price_after');
            $table->dropColumn('full_day_days_selected');

            $table->dropColumn('full_day_check_in_time');

            $table->time('start_time')->nullable(false)->change();
            $table->time('end_time')->nullable(false)->change();
            $table->decimal('price')->nullable(false)->change();
            $table->decimal('price_after')->nullable(false)->change();
            $table->integer('min_guests')->nullable(false)->change();
            $table->integer('max_guests')->nullable(false)->change();
        });
    }
}
