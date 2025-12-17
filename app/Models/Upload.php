<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasUuids;

    const IN_USE = 1;
    const NOT_IN_USE = 0;

    protected $casts = [
        'updated_at' => 'datetime',
    ];

    protected $fillable = ["path", "size", "mime_type", 'in_use'];
}
