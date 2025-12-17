<?php

namespace App\Models;

use App\Enum\ConfigurationType;
use App\Repositories\ConfigurationRepository;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Amenity extends Model
{
    use HasFactory;

    protected $table = 'experience_amenities';

    protected $fillable = [
        'experience_id',
        'name_ar',
        'name_en',
        'available_quantity',
        'price',
        'price_after',
    ];

    /**
     * Get the experience that owns the amenity.
     */
    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

}
