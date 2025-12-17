<?php

namespace App\Models;

use App\Models\Experience;
use App\Models\Upload;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ["name_en", "name_ar", "activation", "city_id", "image_id"];
    protected $hidden = ['image_id'];

    public function image()
    {
        return $this->hasOne(Upload::class, 'id', 'image_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'area_id', "id");
    }

    public function city()
    {
        return $this->belongsTo(City::class ,'city_id' , 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('activation', 1);
    }

    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }
}
