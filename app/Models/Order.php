<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Order extends Model
{
    use HasUuids;

    protected $table = 'orders';
    protected $fillable = [
        'booking_id',
        'booking_ref',
        'transaction_id',
        'fort_id',
        'user_id',
        'amount',
        'transaction_type',
    ];

    public function user() {
        return $this->beelongsTo(User::class);
    }
}
