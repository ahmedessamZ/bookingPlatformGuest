<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChineseColumnsToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
//        // Add Chinese columns to the 'experiences' table
//        Schema::table('experiences', function (Blueprint $table) {
//            $table->string('title_zh')->nullable();
//            $table->longText('description_zh')->nullable();
//            $table->longText('description_stay_zh')->nullable();
//            $table->longText('special_requests_zh')->nullable();
//            $table->longText('food_menu_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'experience_amenities' table
//        Schema::table('experience_amenities', function (Blueprint $table) {
//            $table->string('name_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'categories' table
//        Schema::table('categories', function (Blueprint $table) {
//            $table->string('title_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'about_us' table
//        Schema::table('about_us', function (Blueprint $table) {
//            $table->string('title_zh')->nullable();
//            $table->longText('description_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'areas' table
//        Schema::table('areas', function (Blueprint $table) {
//            $table->string('name_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'cities' table
//        Schema::table('cities', function (Blueprint $table) {
//            $table->string('name_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'countries' table
//        Schema::table('countries', function (Blueprint $table) {
//            $table->string('name_zh')->nullable();
//        });
//
//        // Add Chinese columns to the 'currencies' table
//        Schema::table('currencies', function (Blueprint $table) {
//            $table->string('name_zh')->nullable();
//        });

        // Add Chinese columns to the 'authors' table
        Schema::table('authors', function (Blueprint $table) {
            $table->string('name_zh')->nullable();
        });

        // Add Chinese columns to the 'blog' table
        Schema::table('blog', function (Blueprint $table) {
            $table->string('title_zh')->nullable();
            $table->longText('description_zh')->nullable();
            $table->longText('content_zh')->nullable();
        });

        // Add Chinese columns to the 'faqs' table
        Schema::table('faqs', function (Blueprint $table) {
            $table->string('question_zh')->nullable();
            $table->longText('answer_zh')->nullable();
        });

        // Add Chinese columns to the 'feedback_questions' table
        Schema::table('feedback_questions', function (Blueprint $table) {
            $table->string('question_zh')->nullable();
        });

        // Add Chinese columns to the 'host_languages' table
        Schema::table('host_languages', function (Blueprint $table) {
            $table->string('language_name_zh')->nullable();
        });

        // Add Chinese columns to the 'sliders' table
        Schema::table('sliders', function (Blueprint $table) {
            $table->string('title_zh')->nullable();
            $table->longText('description_zh')->nullable();
            $table->string('tag_zh')->nullable();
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
            $table->dropColumn(['title_zh', 'description_zh', 'description_stay_zh', 'special_requests_zh']);
        });

        Schema::table('experience_amenities', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('title_zh');
        });

        Schema::table('about_us', function (Blueprint $table) {
            $table->dropColumn(['title_zh', 'description_zh']);
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('cities', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('currencies', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('authors', function (Blueprint $table) {
            $table->dropColumn('name_zh');
        });

        Schema::table('blog', function (Blueprint $table) {
            $table->dropColumn(['title_zh', 'description_zh', 'content_zh']);
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn(['question_zh', 'answer_zh']);
        });

        Schema::table('feedback_questions', function (Blueprint $table) {
            $table->dropColumn('question_zh');
        });

        Schema::table('host_languages', function (Blueprint $table) {
            $table->dropColumn('language_name_zh');
        });

        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn(['title_zh', 'description_zh', 'tag_zh']);
        });
    }
}
