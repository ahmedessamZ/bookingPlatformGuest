<?php

use App\Enum\PromoCodeTypes;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeToPromocodes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('promocodes', function (Blueprint $table) {
            $table->enum('type', [PromoCodeTypes::ONE_TIME->value, PromoCodeTypes::MORE_THAN_ONE_TIME->value, null])->default(PromoCodeTypes::ONE_TIME->value);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('promocodes', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
