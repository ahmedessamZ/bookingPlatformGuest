<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ExperienceView extends Model
{
    use HasUuids;
    protected $table = 'experience_views';
    protected $fillable = ["user_id", "experience_id", "id"];

}
