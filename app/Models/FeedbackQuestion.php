<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class FeedbackQuestion extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'question_ar',
        'question_en',
        'type',
        'is_default',
        'options',
        'activation',
        "sort"
    ];


    protected $casts = [
        'is_default' => 'boolean',
        'activation' => 'boolean',
        'options' => 'array',
    ];

    public function userAnswers(): HasMany
    {
        return $this->hasMany(FeedbackAnswer::class, 'question_id');
    }

    public function getOptionsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function scopeActive($query)
    {
        $query->where('activation', true);
    }

    public function scopeDefault($query)
    {
        $query->where('is_default', true);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($feedbackQuestion) {
            $feedbackQuestion->sort = (FeedbackQuestion::max("sort")+1);
        });
    }
}
