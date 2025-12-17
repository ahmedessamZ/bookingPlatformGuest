<?php

namespace App\Models;

use App\Enum\ExperienceType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExperienceTime extends Model
{
    protected $table = 'experience_times';
    use HasUuids;
    protected $fillable = [
        'experience_id',
        'check_in',
        'check_out',
        'type'
    ];

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

    public function scopeIsExperience($query)
    {
        $query->where('type', ExperienceType::EXPERIENCE->value);
    }

    public function scopeIsStay($query)
    {
        $query->where('type', ExperienceType::STAY->value);
    }











}
