<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicCommission extends Setting
{
    protected $table = 'settings';
    protected static function booted()
    {
        static::addGlobalScope('dynamic_commission', function ($query) {
            $query->where('key', 'dynamic_commission');
        });
    }
}
