<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class B2bRequest extends Model
{
    protected $fillable = [
        'request_type',
        'request_slug',
        'full_name',
        'email',
        'number',
        'date',
        'requirements',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];
}
