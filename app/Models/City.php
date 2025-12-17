<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasUuids;
    protected $fillable = ["name_en", "name_ar", "activation", "country_id", "deleted_at"];

    public function scopeActive($query)
    {
        $query->where('activation', 1);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }
}
