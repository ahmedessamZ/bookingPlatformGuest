<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingAmenity extends Model
{
    use HasUuids;

    protected  $table = 'booking_amenities';
    protected  $guarded = [];

    protected $fillable = ['amenity_id', 'booking_id', 'booked_quantity'];

    public function amenity(): BelongsTo
    {
        return $this->belongsTo(Amenity::class);
    }
}
