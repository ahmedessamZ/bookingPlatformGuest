<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

// add active property
/**
 * @property boolean $activation
 */
class Country extends Model
{
    use HasUuids;
    protected  $fillable = [
        "name_en",
        "name_ar",
        "iso",
        "number_allow_digit",
        "activation",
        "deleted_at",
        "currency_name_ar",
        "currency_name_en",
        "currency_symbol",
        "nationality_en",
        "nationality_ar",
        "show_country",
        "show_nationality"
    ];

    public function scopeActive($query)
    {
        return $query->where('activation', true);
    }
}
