<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExperienceCategory extends Pivot
{

    protected $table = "experience_categories";

    protected $fillable = ['category_id', 'experience_id'];

    protected $primaryKey = 'id';
    public $incrementing = true;

    public $timestamps = true;
}
