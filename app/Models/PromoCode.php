<?php

namespace App\Models;

use App\Enum\ActivationType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
use HasUuids;
    protected $fillable = [
        'code', 'discount', 'start_date', 'end_date','description_en','description_ar', 'activation','type',
    ];

    protected $table = 'promocodes';
    public function scopeActive($query)
    {
        $query->where('activation', ActivationType::ACTIVE->value);
    }

    public function users() {
        return $this->belongsToMany(User::class, 'promocode_assign_user', 'promocode_id', 'user_id');
    }

    public function isAvailableForUser() {
        return $this->users()->where('user_id', auth('user')->user()->id)->exists();
    }

    public function isAvailableForApiUser() {
        return $this->users()->where('user_id', auth('api')->user()->id)->exists();
    }

    public function isActive() {
        return $this->where('activation', ActivationType::ACTIVE->value)->exists();
    }

    public function isExpire() {
        return Carbon::now()->between($this->start_date, $this->end_date);
    }

    public function isUpcoming() {
        return Carbon::now()->lt($this->start_date);
    }
}
