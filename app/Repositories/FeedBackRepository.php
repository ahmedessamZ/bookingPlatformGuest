<?php


namespace App\Repositories;

use App\Enum\FeedbackQuestionsTypes;
use App\Models\Booking;
use App\Models\FeedbackAnswer;
use App\Models\FeedbackQuestion;
use App\Repositories\Interfaces\FeedBackRepositoryInterface;
use App\Models\Rate;
use App\DTOs\Common\AbstractDTO;

class FeedBackRepository extends Repository implements FeedBackRepositoryInterface
{
    public function __construct(FeedbackQuestion $model)
    {
        parent::__construct($model);
    }


    public function getQuestions(string $booking_id, AbstractDTO $dto)
    {
        return $this->getModel()->active()->orderBy("sort")->get();
    }

    private function getRateQuestionId()
    {
        return $this->getModel()->active()->orderBy("sort")->where('is_default', 1)->where("type", FeedbackQuestionsTypes::STARS->value)->first()->id ?? null;
    }

    private function getRateReviewQuestionId()
    {
        return $this->getModel()->active()->orderBy("sort")->where('is_default', 1)->where("type", FeedbackQuestionsTypes::TEXT->value)->first()->id ?? null;
    }

    public function storeAnswers(Booking $booking, string $user_id, AbstractDTO $dto)
    {
        $rateQuestionId = $this->getRateQuestionId();
        $reviewQuestionId = $this->getRateReviewQuestionId();
        $rate = 0;
        $review = "";
        $answers = array_map(function ($answer) use ($booking, $user_id, $rateQuestionId, $reviewQuestionId, &$rate, &$review) {
            if (($answer['id'] == $rateQuestionId) && is_numeric($answer['answer'])) {
                $rate = $answer['answer'];
            }
            if (($answer['id'] == $reviewQuestionId)) {
                $review = $answer['answer'];
            }
            return [
                'id' => \Str::uuid(),
                'question_id' => $answer['id'],
                'answer' => $answer['answer'],
                'booking_id' => $booking->id,
                'user_id' => $user_id,
            ];
        }, $dto->getAnswers());

        FeedbackAnswer::query()->insert($answers);

        if (!$rate) {
            return;
        }
        Rate::create([
            "user_id"       => $user_id,
            "ratable_type"  => "Experience",
            "ratable_id"    => $booking->experience_id,
            "rate"          => $rate,
            "description"   => $review
        ]);
    }
}
