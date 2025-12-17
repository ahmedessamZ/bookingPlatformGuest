<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecificDay  extends Model
{

    protected $table = 'experience_specific_dates';
    protected $fillable = ['experience_id', 'specific_date'];

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }
}
