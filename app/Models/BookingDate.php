<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class BookingDate extends Model
{
    use HasUuids;

    protected  $table = 'booking_dates';
    protected  $guarded = [];

    protected $fillable = ['booking_date', 'booking_id', "price"];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
