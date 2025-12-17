<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToMediasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->string('description_ar')->nullable();
            $table->string('description_en')->nullable();
            $table->longText('content_ar')->nullable();
            $table->longText('content_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->date('date')->nullable();
            $table->string('video_url')->nullable();
            $table->renameColumn('title', 'title_en');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->dropColumn('description_ar');
            $table->dropColumn('description_en');
            $table->dropColumn('content_ar');
            $table->dropColumn('content_en');
            $table->dropColumn('title_ar');
            $table->dropColumn('date');
            $table->dropColumn('video_url');
            $table->renameColumn('title_en', 'title');
        });
    }
}
