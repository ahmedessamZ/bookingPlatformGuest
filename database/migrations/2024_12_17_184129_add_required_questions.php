<?php

use App\Models\FeedbackQuestion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRequiredQuestions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $questions = [
            [
                'question_en' => 'Rate Us',
                'question_ar' => 'قيمنا',
                'type' => 1,
                'is_default' => true,
                'options' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question_en' => 'Add a Comment to Your Rating',
                'question_ar' => 'أضف تعليقًا على تقييمك',
                'type' => 2,
                'is_default' => true,
                'options' => null,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'question_en' => 'What could we improve ?',
                'question_ar' => 'ما الذي يمكننا تحسينه ؟',
                'type' => 2,
                'is_default' => false,
                'options' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        foreach ($questions as $question) {
            FeedbackQuestion::create($question);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
