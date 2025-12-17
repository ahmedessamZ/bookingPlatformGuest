<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'currencies';
    protected $fillable = ['name_en', 'name_ar', 'status', 'code'];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
