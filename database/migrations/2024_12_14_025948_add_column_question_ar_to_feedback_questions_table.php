<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnQuestionArToFeedbackQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('feedback_questions', function (Blueprint $table) {
            $table->renameColumn('question', 'question_en');
            $table->string('question_ar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('feedback_questions', function (Blueprint $table) {
            $table->renameColumn('question_en', 'question');
            $table->dropColumn('question_ar');
        });
    }
}
