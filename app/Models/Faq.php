<?php

namespace App\Models;

use App\Enum\ActivationTypes;
use App\Enum\AppTypes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasUuids;

    protected $fillable = ["question_en", "question_ar", "answer_en", "answer_ar", "activation", "app_type", 'slug'];

    protected $attributes = [
        "app_type" => AppTypes::USER_APP
    ];

    public function scopeActive($query)
    {
        return $query->where("activation", ActivationTypes::ACTIVE->value);
    }
}
