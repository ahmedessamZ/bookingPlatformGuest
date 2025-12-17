<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Favourite extends Model
{
    use HasUuids;

    protected $table = 'favourables';

    protected $fillable = ['user_id', 'favourable_id', 'favourable_type'];

    /**
     * Get the favouritable entity that the favourite belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function favouritable()
    {
        return $this->morphTo('favourables' , 'favourable_type', 'favourable_id');
    }

    public function experience()
    {
        return $this->belongsTo(Experience::class, 'experience_id');
    }

}
