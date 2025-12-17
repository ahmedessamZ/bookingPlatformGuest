<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFoodMenuColumnsToExperiencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->boolean('have_food_menu')->default(false);
            $table->longText('food_menu_ar')->nullable();
            $table->longText('food_menu_en')->nullable();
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
            $table->dropColumn('have_food_menu');
            $table->dropColumn('food_menu_ar');
            $table->dropColumn('food_menu_en');
        });
    }
}
