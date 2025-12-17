<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropUnique(['title_ar']);
            $table->dropUnique(['title_en']);
            $table->unique(['title_ar', 'deleted_at']);
            $table->unique(['title_en', 'deleted_at']);
        });
    }

    public function down()
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropUnique(['title_ar', 'deleted_at']);
            $table->dropUnique(['title_en', 'deleted_at']);
            $table->unique(['title_ar']);
            $table->unique(['title_en']);
        });
    }
};
